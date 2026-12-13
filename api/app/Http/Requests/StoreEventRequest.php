<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->tieneRol('administrador', 'organizador');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'lugar_id' => ['required', 'integer', 'exists:lugares,id'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
            'date_format' => 'El campo :attribute debe tener formato año-mes-día.',
            'exists' => 'Elige una opción válida en :attribute.',
            'integer' => 'Elige una opción válida en :attribute.',
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'título', 'description' => 'descripción', 'event_date' => 'fecha', 'lugar_id' => 'lugar', 'categoria_id' => 'categoría'];
    }
}
