<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'dias_aviso' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del medicamento es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'dias_aviso.integer' => 'El umbral de aviso debe ser un número entero.',
            'dias_aviso.min' => 'Los días de aviso deben ser mayores a 0 o dejarse vacíos.',
        ];
    }
}
