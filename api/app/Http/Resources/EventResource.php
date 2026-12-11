<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user('sanctum');

        return [
            'puede_gestionar' => $user ? $this->puedeGestionar($user) : false,
            'inscrito' => $user ? $this->inscritos()->where('users.id', $user->id)->exists() : false,
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'event_date' => $this->event_date->format('Y-m-d'),
            'estado' => $this->estado,
            'lugar_id' => $this->lugar_id,
            'categoria_id' => $this->categoria_id,
            'location' => $this->location,
            'category' => $this->category,
            'capacidad' => $this->lugar->capacidad,
            'inscritos' => $this->inscritos()->count(),
        ];
    }
}
