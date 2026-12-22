<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUmbralRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dias_aviso' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'dias_aviso.integer' => 'El umbral de aviso debe ser un número entero.',
            'dias_aviso.min' => 'Los días de aviso deben ser mayores a 0 o dejarse vacíos.',
        ];
    }
}
