<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->tieneRol('administrador', 'mesero');
    }

    public function rules(): array
    {
        return [
            'mesa_id' => [
                'required',
                Rule::exists('mesas', 'id')->where('activa', true),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mesa_id.required' => 'Debes seleccionar una mesa.',
            'mesa_id.exists' => 'La mesa seleccionada no existe o está inactiva.',
        ];
    }
}
