<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * T-08 (HU-04 a HU-08): tabla productos (catalogo del menu).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();                                  // bigint PK
            $table->string('nombre', 100)->unique();       // unico, no nulo
            $table->string('categoria', 20);               // 'plato' o 'bebida'
            $table->decimal('precio', 10, 2);              // numeric(10,2), mayor a 0
            $table->boolean('activo')->default(true);      // por defecto true
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE productos ADD CONSTRAINT productos_categoria_check CHECK (categoria IN ('plato', 'bebida'))");
            DB::statement('ALTER TABLE productos ADD CONSTRAINT productos_precio_check CHECK (precio > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
