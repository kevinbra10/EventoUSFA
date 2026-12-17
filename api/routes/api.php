<?php

use App\Http\Controllers\Api\{AuthController, EventController, RegistroController, UsuarioController};
use App\Models\{Categoria, Lugar};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::apiResource('events', EventController::class)->only(['index', 'show']);
Route::get('catalogos', fn () => ['lugares' => Lugar::all(), 'categorias' => Categoria::all()]);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('events', EventController::class)->only(['store', 'update', 'destroy']);
    Route::get('events/{event}/registros', [RegistroController::class, 'index']);
    Route::post('events/{event}/registros', [RegistroController::class, 'store']);
    Route::delete('events/{event}/registros', [RegistroController::class, 'destroy']);
    Route::get('me', fn (Request $r) => $r->user()->perfil());
    Route::post('logout', function (Request $r) {
        $r->user()->currentAccessToken()->delete();
        return response()->noContent();
    });
    Route::get('usuarios', [UsuarioController::class, 'index']);
    Route::put('usuarios/{user}/rol', [UsuarioController::class, 'rol']);
    Route::patch('usuarios/{user}/activo', [UsuarioController::class, 'activo']);
});
