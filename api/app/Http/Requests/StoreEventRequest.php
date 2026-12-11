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
}
