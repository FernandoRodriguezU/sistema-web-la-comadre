<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrecioRequest;
use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestion del menu (solo Administrador): HU-04 a HU-08.
 * No existe accion de eliminar: los productos solo se desactivan.
 */
class ProductoController extends Controller
{
    /** T-09 (HU-04): lista con buscador por nombre. */
    public function index(Request $request): View
    {
        $buscar = (string) $request->query('buscar', '');

        $productos = Producto::buscar($buscar)
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('productos.index', compact('productos', 'buscar'));
    }

    /** T-10 (HU-05): formulario de registro. */
    public function create(): View
    {
        return view('productos.create', ['categorias' => Producto::CATEGORIAS]);
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        Producto::create($request->validated() + ['activo' => true]);

        return redirect()->route('productos.index')
            ->with('ok', 'Producto registrado correctamente.');
    }

    /** T-11 y T-12 (HU-06, HU-07): pantalla de edicion. */
    public function edit(Producto $producto): View
    {
        return view('productos.edit', [
            'producto' => $producto,
            'categorias' => Producto::CATEGORIAS,
        ]);
    }

    /** T-11 (HU-06): cambia nombre y categoria. */
    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $producto->update($request->safe()->only(['nombre', 'categoria']));

        return redirect()->route('productos.index')
            ->with('ok', 'Datos del producto actualizados.');
    }

    /** T-12 (HU-07): cambia solo el precio. */
    public function actualizarPrecio(PrecioRequest $request, Producto $producto): RedirectResponse
    {
        $producto->update(['precio' => $request->validated('precio')]);

        return redirect()->route('productos.index')
            ->with('ok', "Precio de «{$producto->nombre}» actualizado a {$producto->precio_bs}.");
    }

    /** T-13 (HU-08): activa o desactiva, nunca elimina. */
    public function cambiarEstado(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => ! $producto->activo]);

        $estado = $producto->activo ? 'activado' : 'desactivado';

        return back()->with('ok', "Producto «{$producto->nombre}» {$estado}.");
    }
}
