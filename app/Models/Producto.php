<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Producto del menu. Nunca se elimina: se activa o desactiva (HU-08).
 */
class Producto extends Model
{
    public const CATEGORIAS = ['plato' => 'Plato', 'bebida' => 'Bebida'];

    protected $table = 'productos';

    protected $fillable = ['nombre', 'categoria', 'precio', 'activo'];

    protected $attributes = [
        'activo' => true,
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    /**
     * Filtra por nombre sin distinguir mayusculas (HU-04).
     * Si el texto es un numero, tambien busca por codigo (id) exacto.
     */
    public function scopeBuscar(Builder $query, ?string $texto): Builder
    {
        $texto = trim((string) $texto);

        if ($texto === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($texto) {
            $q->whereRaw('LOWER(nombre) LIKE ?', ['%'.mb_strtolower($texto).'%']);

            if (ctype_digit($texto)) {
                $q->orWhere('id', (int) $texto);
            }
        });
    }

    /** Solo productos que se pueden vender (se usara en el Sprint 2). */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    /** Precio con formato boliviano: 17,00 Bs */
    public function getPrecioBsAttribute(): string
    {
        return number_format((float) $this->precio, 2, ',', '.').' Bs';
    }
}
