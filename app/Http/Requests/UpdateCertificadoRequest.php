<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCertificadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date'],
            'duracion' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la capacitación es obligatorio.',
            'nombre.string' => 'El nombre de la capacitación debe ser un texto válido.',
            'nombre.max' => 'El nombre de la capacitación no puede exceder los 150 caracteres.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha debe tener un formato válido.',
            'duracion.required' => 'La duración es obligatoria.',
            'duracion.string' => 'La duración debe ser un texto válido.',
            'duracion.max' => 'La duración no puede exceder los 100 caracteres.',
        ];
    }
}
