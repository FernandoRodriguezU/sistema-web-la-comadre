<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

/**
 * Productos de EJEMPLO para probar la lista y el buscador.
 * Reemplacelos por los productos reales de la cartilla del restaurante.
 */
class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Salchipapa', 'categoria' => 'plato', 'precio' => 15.00],
            ['nombre' => 'Salchipapa especial', 'categoria' => 'plato', 'precio' => 20.00],
            ['nombre' => 'Pollo frito', 'categoria' => 'plato', 'precio' => 18.00],
            ['nombre' => 'Refresco de durazno', 'categoria' => 'bebida', 'precio' => 5.00],
            ['nombre' => 'Gaseosa 2 litros', 'categoria' => 'bebida', 'precio' => 15.00],
        ];

        foreach ($productos as $p) {
            Producto::firstOrCreate(['nombre' => $p['nombre']], $p);
        }
    }
}
