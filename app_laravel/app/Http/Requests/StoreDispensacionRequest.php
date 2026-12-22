<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDispensacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lote_id' => ['required', 'integer', 'exists:lotes,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'fecha_dispensacion' => ['required', 'date_format:Y-m-d'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'lote_id.required' => 'Debe seleccionar un lote.',
            'lote_id.exists' => 'El lote seleccionado no existe.',
            'cantidad.required' => 'La cantidad a dispensar es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad a dispensar debe ser mayor a cero.',
            'fecha_dispensacion.required' => 'La fecha de dispensación es obligatoria.',
            'fecha_dispensacion.date_format' => 'La fecha de dispensación debe tener un formato válido (AAAA-MM-DD).',
            'observacion.max' => 'La observación no puede superar los 255 caracteres.',
        ];
    }
}
