<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function roles() { return $this->belongsToMany(Rol::class, 'usuario_rol', 'user_id', 'rol_id'); }
    public function tieneRol(string ...$nombres): bool { return $this->roles()->whereIn('nombre', $nombres)->exists(); }
    public function darRol(string $nombre): void { $this->roles()->syncWithoutDetaching([Rol::firstOrCreate(compact('nombre'))->id]); }
    public function perfil(): array { return ['id' => $this->id, 'name' => $this->name, 'email' => $this->email, 'roles' => $this->roles()->pluck('nombre')]; }
}
