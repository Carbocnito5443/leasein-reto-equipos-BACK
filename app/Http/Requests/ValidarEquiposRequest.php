<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ValidarEquiposRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'codigos' => ['required', 'array', 'list', 'min:1', 'max:500'],
            'codigos.*' => ['bail', 'required', 'string', 'max:64'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigos.required' => 'Ingresa al menos un código.',
            'codigos.array' => 'Envía los códigos como una lista.',
            'codigos.list' => 'Envía los códigos como una lista.',
            'codigos.min' => 'Ingresa al menos un código.',
            'codigos.max' => 'Puedes validar hasta 500 códigos por consulta.',
            'codigos.*.required' => 'Cada código debe tener contenido.',
            'codigos.*.string' => 'Cada código debe ser texto.',
            'codigos.*.max' => 'Cada código puede tener hasta 64 caracteres.',
        ];
    }
}
