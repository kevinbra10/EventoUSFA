<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ], $this->mensajes());
        $user = User::create($data);
        $user->darRol('estudiante');

        return response()->json($this->sesion($user), 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']], $this->mensajes());
        $user = User::where('email', $data['email'])->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 422, 'Correo o contraseña incorrectos.');

        abort_unless($user->activo, 403, 'Tu cuenta está desactivada. Contacta a un administrador.');

        return $this->sesion($user);
    }

    private function mensajes(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Escribe un correo válido.',
            'email.unique' => 'Ese correo ya tiene una cuenta.',
            'password.required' => 'Escribe tu contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }

    private function sesion(User $user): array
    {
        return ['token' => $user->createToken('spa')->plainTextToken, 'user' => $user->perfil()];
    }
}
