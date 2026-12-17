<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * T-02 (HU-01): tabla usuarios con el campo rol.
 * Tambien crea la tabla sessions que Laravel usa para guardar las sesiones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();                              // bigint PK
            $table->string('nombre', 100);             // no nulo
            $table->string('usuario', 50)->unique();   // unico
            $table->string('password', 255);           // cifrado con bcrypt
            $table->string('rol', 20);                 // 'administrador' o 'cajero'
            $table->timestamps();
        });

        // Restriccion de rol en la base de datos (solo PostgreSQL).
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE usuarios ADD CONSTRAINT usuarios_rol_check CHECK (rol IN ('administrador', 'cajero'))");
        }

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('usuarios');
    }
};
