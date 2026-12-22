<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medicamento_id' => ['required', 'integer', 'exists:medicamentos,id'],
            'codigo_lote' => ['required', 'string', 'max:50'],
            'cantidad_inicial' => ['required', 'integer', 'min:1'],
            'fecha_vencimiento' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function messages(): array
    {
        return [
            'medicamento_id.required' => 'Debe seleccionar un medicamento.',
            'medicamento_id.exists' => 'El medicamento seleccionado no existe.',
            'codigo_lote.required' => 'El código de lote es obligatorio.',
            'codigo_lote.max' => 'El código de lote no puede superar los 50 caracteres.',
            'cantidad_inicial.required' => 'La cantidad inicial es obligatoria.',
            'cantidad_inicial.integer' => 'La cantidad inicial debe ser un número entero.',
            'cantidad_inicial.min' => 'La cantidad inicial debe ser mayor a cero.',
            'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
            'fecha_vencimiento.date_format' => 'La fecha de vencimiento debe tener un formato válido (AAAA-MM-DD).',
        ];
    }
}
