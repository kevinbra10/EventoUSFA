<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['categoria_id', 'lugar_id', 'creador_id', 'title', 'description', 'event_date', 'estado'];
    protected $casts = ['event_date' => 'date:Y-m-d'];
    protected $with = ['lugar', 'categoria'];
    protected $appends = ['location', 'category'];

    public function inscritos() { return $this->belongsToMany(User::class, 'registros'); }
    public function puedeGestionar(User $user): bool { return $user->tieneRol('administrador') || $this->creador_id === $user->id; }
    public function lugar() { return $this->belongsTo(Lugar::class); }
    public function categoria() { return $this->belongsTo(Categoria::class); }
    public function getLocationAttribute() { return $this->lugar?->nombre; }
    public function getCategoryAttribute() { return $this->categoria?->nombre; }
}
