<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * HU-07: actualizar precio (debe ser mayor a 0).
 */
class PrecioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdministrador() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['precio' => str_replace(',', '.', trim((string) $this->input('precio')))]);
    }

    public static function reglaPrecio(): array
    {
        return ['required', 'numeric', 'gt:0', 'max:99999999.99', 'decimal:0,2'];
    }

    public static function mensajesPrecio(): array
    {
        return [
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.gt' => 'El precio debe ser mayor a 0.',
            'precio.max' => 'El precio es demasiado alto.',
            'precio.decimal' => 'El precio puede tener como máximo 2 decimales.',
        ];
    }

    public function rules(): array
    {
        return ['precio' => self::reglaPrecio()];
    }

    public function messages(): array
    {
        return self::mensajesPrecio();
    }
}
