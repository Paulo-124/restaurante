<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductoRequest extends StoreProductoRequest
{
    /**
     * Reglas de validación para actualizar un producto.
     */
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('productos', 'nombre')
                    ->ignore($this->route('producto')),
            ],
            'descripcion' => ['nullable', 'string', 'max:200'],
            'precio' => ['required', 'numeric', 'min:0.5', 'max:9999.99', 'decimal:0,2'],
        ];
    }
}
