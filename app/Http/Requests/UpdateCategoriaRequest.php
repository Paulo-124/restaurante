<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends StoreCategoriaRequest
{
    /**
     * Reglas de validación para actualizar una categoría.
     */
    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:60',
                Rule::unique('categorias', 'nombre')
                    ->ignore($this->route('categoria')),
            ],
            'descripcion' => ['nullable', 'string', 'max:150'],
        ];
    }
}
