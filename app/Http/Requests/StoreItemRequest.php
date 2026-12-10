<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->tieneRol('administrador', 'mesero');
    }

    public function rules(): array
    {
        return [
            'producto_id' => [
                'required',
                Rule::exists('productos', 'id')->where('activo', true),
            ],
            'cantidad' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
            'observacion' => [
                'nullable',
                'string',
                'max:200',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'producto_id.required' => 'Debes seleccionar un producto.',
            'producto_id.exists' => 'El producto seleccionado no existe o está inactivo.',
            'cantidad.required' => 'Debes indicar la cantidad.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad mínima es 1.',
            'cantidad.max' => 'La cantidad máxima es 20.',
            'observacion.string' => 'La observación debe ser un texto.',
            'observacion.max' => 'La observación no puede superar los 200 caracteres.',
        ];
    }
}
