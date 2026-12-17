<?php

namespace App\Http\Requests;

use App\Models\Producto;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validaciones de nombre y categoria (HU-05 y HU-06).
 * Al registrar tambien se valida el precio.
 */
class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdministrador() ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Quita espacios repetidos: "  Pollo   frito " -> "Pollo frito"
        $this->merge([
            'nombre' => preg_replace('/\s+/', ' ', trim((string) $this->input('nombre'))),
        ]);

        if ($this->has('precio')) {
            // Acepta coma decimal: "17,50" -> "17.50"
            $this->merge(['precio' => str_replace(',', '.', trim((string) $this->input('precio')))]);
        }
    }

    public function rules(): array
    {
        $producto = $this->route('producto'); // null al registrar

        $reglas = [
            'nombre' => [
                'required', 'string', 'max:100',
                // Nombre unico sin distinguir mayusculas ("Salchipapa" = "salchipapa")
                function (string $attribute, mixed $value, Closure $fail) use ($producto) {
                    $existe = Producto::whereRaw('LOWER(nombre) = ?', [mb_strtolower($value)])
                        ->when($producto, fn ($q) => $q->where('id', '!=', $producto->id))
                        ->exists();

                    if ($existe) {
                        $fail('Ya existe un producto con ese nombre.');
                    }
                },
            ],
            'categoria' => ['required', Rule::in(array_keys(Producto::CATEGORIAS))],
        ];

        if (! $producto) {
            $reglas['precio'] = PrecioRequest::reglaPrecio();
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
            'categoria.required' => 'Seleccione una categoría.',
            'categoria.in' => 'La categoría debe ser plato o bebida.',
            ...PrecioRequest::mensajesPrecio(),
        ];
    }
}
