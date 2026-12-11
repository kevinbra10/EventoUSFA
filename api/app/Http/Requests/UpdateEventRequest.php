<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('event')->puedeGestionar($this->user());
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'lugar_id' => ['sometimes', 'required', 'integer', 'exists:lugares,id'],
            'categoria_id' => ['sometimes', 'required', 'integer', 'exists:categorias,id'],
        ];
    }
}
