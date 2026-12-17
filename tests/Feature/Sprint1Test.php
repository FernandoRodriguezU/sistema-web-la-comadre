<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * T-14: pruebas funcionales P-01 a P-10 del Sprint 1.
 * Ejecutar con:  php artisan test
 * (usan una base SQLite en memoria; no tocan Supabase)
 */
class Sprint1Test extends TestCase
{
    use RefreshDatabase;

    private Usuario $admin;
    private Usuario $cajero;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Usuario::create(['nombre' => 'Administrador', 'usuario' => 'admin', 'password' => 'clave-admin-prueba', 'rol' => 'administrador']);
        $this->cajero = Usuario::create(['nombre' => 'Cajero', 'usuario' => 'cajero', 'password' => 'clave-cajero-prueba', 'rol' => 'cajero']);
    }

    private function producto(array $datos = []): Producto
    {
        return Producto::create($datos + ['nombre' => 'Salchipapa', 'categoria' => 'plato', 'precio' => 15]);
    }

    public function test_p01_admin_ingresa_con_credenciales_correctas(): void
    {
        $this->post('/login', ['usuario' => 'admin', 'password' => 'clave-admin-prueba'])
            ->assertRedirect('/inicio');

        $this->assertAuthenticatedAs($this->admin);
        $this->get('/inicio')->assertSee('Inicio del Administrador');
    }

    public function test_p01b_cajero_ingresa_y_ve_su_inicio(): void
    {
        $this->post('/login', ['usuario' => 'cajero', 'password' => 'clave-cajero-prueba']);

        $this->get('/inicio')
            ->assertSee('Inicio del Cajero')
            ->assertDontSee('Menú (productos)');
    }

    public function test_p01c_la_contrasena_se_guarda_cifrada(): void
    {
        $guardada = Usuario::where('usuario', 'admin')->value('password');

        $this->assertNotSame('clave-admin-prueba', $guardada);
        $this->assertTrue(Hash::check('clave-admin-prueba', $guardada));
        $this->assertStringStartsWith('$2y$', $guardada); // bcrypt
    }

    public function test_p02_contrasena_incorrecta_muestra_error(): void
    {
        $this->from('/login')
            ->post('/login', ['usuario' => 'admin', 'password' => 'incorrecta'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('usuario');

        $this->assertGuest();
    }

    public function test_p03_cerrar_sesion_y_volver_atras_pide_credenciales(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/inicio');
        $this->assertStringContainsString('no-store', $respuesta->headers->get('Cache-Control'));

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/inicio')->assertRedirect('/login');
    }

    public function test_p04_cajero_no_puede_entrar_a_productos(): void
    {
        $this->actingAs($this->cajero)
            ->get('/productos')
            ->assertRedirect('/inicio')
            ->assertSessionHas('error');

        $this->actingAs($this->cajero)
            ->post('/productos', ['nombre' => 'X', 'categoria' => 'plato', 'precio' => 5])
            ->assertRedirect('/inicio');

        $this->assertDatabaseMissing('productos', ['nombre' => 'X']);
    }

    public function test_p05_buscador_filtra_por_nombre(): void
    {
        $this->producto(['nombre' => 'Salchipapa']);
        $this->producto(['nombre' => 'Salchipapa especial', 'precio' => 20]);
        $this->producto(['nombre' => 'Pollo frito', 'precio' => 18]);

        $this->actingAs($this->admin)
            ->get('/productos?buscar=salchi')
            ->assertSee('Salchipapa')
            ->assertSee('Salchipapa especial')
            ->assertDontSee('Pollo frito');
    }

    public function test_p05b_lista_muestra_precio_en_bs_y_estado(): void
    {
        $this->producto();

        $this->actingAs($this->admin)->get('/productos')
            ->assertSee('Salchipapa')
            ->assertSee('Plato')
            ->assertSee('15,00 Bs')
            ->assertSee('Activo');
    }

    public function test_p05c_registrar_producto_valido_queda_activo(): void
    {
        $this->actingAs($this->admin)
            ->post('/productos', ['nombre' => 'Pique macho', 'categoria' => 'plato', 'precio' => '35,50'])
            ->assertRedirect('/productos');

        $this->assertDatabaseHas('productos', ['nombre' => 'Pique macho', 'activo' => true]);
        $this->assertSame('35.50', Producto::firstWhere('nombre', 'Pique macho')->precio);
    }

    public function test_p06_no_registra_precio_cero_o_negativo(): void
    {
        foreach (['0', '-5'] as $precio) {
            $this->actingAs($this->admin)
                ->post('/productos', ['nombre' => 'Sopa', 'categoria' => 'plato', 'precio' => $precio])
                ->assertSessionHasErrors('precio');
        }

        $this->assertDatabaseMissing('productos', ['nombre' => 'Sopa']);
    }

    public function test_p06b_no_registra_nombre_vacio(): void
    {
        $this->actingAs($this->admin)
            ->post('/productos', ['nombre' => '   ', 'categoria' => 'plato', 'precio' => 10])
            ->assertSessionHasErrors('nombre');

        $this->assertSame(0, Producto::count());
    }

    public function test_p07_no_registra_nombre_repetido(): void
    {
        $this->producto();

        $this->actingAs($this->admin)
            ->post('/productos', ['nombre' => 'salchipapa', 'categoria' => 'plato', 'precio' => 12])
            ->assertSessionHasErrors(['nombre' => 'Ya existe un producto con ese nombre.']);

        $this->assertSame(1, Producto::count());
    }

    public function test_p08_cambiar_categoria(): void
    {
        $producto = $this->producto(['nombre' => 'Mocochinchi', 'categoria' => 'plato', 'precio' => 5]);

        $this->actingAs($this->admin)
            ->put("/productos/{$producto->id}", ['nombre' => 'Mocochinchi', 'categoria' => 'bebida'])
            ->assertRedirect('/productos');

        $this->assertSame('bebida', $producto->fresh()->categoria);
        $this->get('/productos')->assertSee('Bebida');
    }

    public function test_p08b_editar_no_acepta_nombre_de_otro_producto(): void
    {
        $this->producto(['nombre' => 'Salchipapa']);
        $otro = $this->producto(['nombre' => 'Pollo frito']);

        $this->actingAs($this->admin)
            ->put("/productos/{$otro->id}", ['nombre' => 'Salchipapa', 'categoria' => 'plato'])
            ->assertSessionHasErrors('nombre');

        $this->assertSame('Pollo frito', $otro->fresh()->nombre);
    }

    public function test_p09_cambiar_precio_de_15_a_17(): void
    {
        $producto = $this->producto();

        $this->actingAs($this->admin)
            ->patch("/productos/{$producto->id}/precio", ['precio' => '17'])
            ->assertRedirect('/productos');

        $this->assertSame('17.00', $producto->fresh()->precio);
        $this->get('/productos')->assertSee('17,00 Bs');
    }

    public function test_p09b_rechaza_precio_cero_al_actualizar(): void
    {
        $producto = $this->producto();

        $this->actingAs($this->admin)
            ->patch("/productos/{$producto->id}/precio", ['precio' => '0'])
            ->assertSessionHasErrors('precio');

        $this->assertSame('15.00', $producto->fresh()->precio);
    }

    public function test_p10_desactivar_no_elimina(): void
    {
        $producto = $this->producto();

        $this->actingAs($this->admin)->patch("/productos/{$producto->id}/estado");

        $this->assertFalse($producto->fresh()->activo);
        $this->assertSame(1, Producto::count());
        $this->get('/productos')->assertSee('Inactivo');

        // Volver a activar
        $this->patch("/productos/{$producto->id}/estado");
        $this->assertTrue($producto->fresh()->activo);
    }

    public function test_p10b_no_existe_ruta_para_eliminar(): void
    {
        $producto = $this->producto();

        $this->actingAs($this->admin)->delete("/productos/{$producto->id}")->assertStatus(405);
        $this->assertSame(1, Producto::count());
    }
}
