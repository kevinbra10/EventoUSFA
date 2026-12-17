<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    private function soloAdmin(Request $request): void
    {
        abort_unless($request->user()->tieneRol('administrador'), 403);
    }

    public function index(Request $request)
    {
        $this->soloAdmin($request);

        return User::withCount(['eventosCreados', 'inscripciones'])->orderBy('name')->get()->map(fn (User $u) => $u->perfil() + [
            'eventos' => $u->eventos_creados_count,
            'inscripciones' => $u->inscripciones_count,
        ]);
    }

    public function rol(Request $request, User $user)
    {
        $this->soloAdmin($request);
        $data = $request->validate(['rol' => ['required', 'in:estudiante,organizador,administrador']], ['rol.*' => 'Elige un rol válido.']);
        abort_if($user->is($request->user()), 422, 'No puedes cambiar tu propio rol.');
        $user->cambiarRol($data['rol']);

        return $user->perfil();
    }

    public function activo(Request $request, User $user)
    {
        $this->soloAdmin($request);
        $data = $request->validate(['activo' => ['required', 'boolean']]);
        abort_if($user->is($request->user()), 422, 'No puedes desactivar tu propia cuenta.');
        $user->activo = $data['activo'];
        $user->save();
        if (! $user->activo) {
            $user->tokens()->delete();
        }

        return $user->perfil();
    }
}
