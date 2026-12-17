<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Cuenta del sistema. Solo hay dos: Administrador (propietario)
 * y Cajero (compartida por los dos cajeros).
 */
class Usuario extends Authenticatable
{
    public const ROL_ADMINISTRADOR = 'administrador';
    public const ROL_CAJERO = 'cajero';

    protected $table = 'usuarios';

    protected $fillable = ['nombre', 'usuario', 'password', 'rol'];

    protected $hidden = ['password'];

    // La tabla no tiene remember_token (no se usa "recordarme").
    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // se guarda cifrada con bcrypt
        ];
    }

    public function esAdministrador(): bool
    {
        return $this->rol === self::ROL_ADMINISTRADOR;
    }

    public function esCajero(): bool
    {
        return $this->rol === self::ROL_CAJERO;
    }
}
