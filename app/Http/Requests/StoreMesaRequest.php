<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMesaRequest extends FormRequest
{
    /**
     * Determina si se autoriza la solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para registrar una mesa.
     */
    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:10',
                'regex:/^[A-Z][A-Z0-9-]*$/',
                Rule::unique('mesas', 'codigo'),
            ],

            'capacidad' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [
            'codigo.required' => 'El código de la mesa es obligatorio.',
            'codigo.max' => 'El código no debe superar los 10 caracteres.',
            'codigo.regex' => 'El código debe comenzar con una letra mayúscula y contener solo letras, números o guiones.',
            'codigo.unique' => 'Ya existe una mesa con ese código.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad mínima es de 1 persona.',
            'capacidad.max' => 'La capacidad máxima es de 20 personas.',
        ];
    }

    /**
     * Normaliza los datos antes de validarlos.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'codigo' => strtoupper(trim((string) $this->input('codigo', ''))),
        ]);
    }
}
