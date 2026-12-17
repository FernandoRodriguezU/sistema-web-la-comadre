<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * T-02 (HU-01): crea las dos cuentas del prototipo.
 * Las contraseñas NO van en el codigo: se leen del archivo .env
 * (ADMIN_PASSWORD y CAJERO_PASSWORD) y se guardan cifradas con bcrypt.
 */
class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $cuentas = [
            [
                'nombre' => 'Administrador',
                'usuario' => env('ADMIN_USUARIO', 'admin'),
                'password' => env('ADMIN_PASSWORD'),
                'rol' => Usuario::ROL_ADMINISTRADOR,
            ],
            [
                'nombre' => 'Cajero',
                'usuario' => env('CAJERO_USUARIO', 'cajero'),
                'password' => env('CAJERO_PASSWORD'),
                'rol' => Usuario::ROL_CAJERO,
            ],
        ];

        foreach ($cuentas as $cuenta) {
            if (empty($cuenta['password'])) {
                throw new RuntimeException('Falta ADMIN_PASSWORD o CAJERO_PASSWORD en el archivo .env');
            }

            Usuario::updateOrCreate(
                ['usuario' => $cuenta['usuario']],
                $cuenta // el cast 'hashed' cifra la contraseña
            );
        }
    }
}
