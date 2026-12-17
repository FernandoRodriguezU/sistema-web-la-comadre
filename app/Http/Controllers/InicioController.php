<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * HU-03: cada rol ve su propia pantalla de inicio.
 */
class InicioController extends Controller
{
    public function __invoke(Request $request): View
    {
        if ($request->user()->esAdministrador()) {
            return view('inicio.administrador', [
                'totalProductos' => Producto::count(),
                'productosActivos' => Producto::activos()->count(),
            ]);
        }

        return view('inicio.cajero');
    }
}
