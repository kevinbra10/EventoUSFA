<?php

use App\Http\Controllers\Api\{AuthController, EventController, RegistroController};
use App\Models\{Categoria, Lugar, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::apiResource('events', EventController::class)->only(['index', 'show']);
Route::get('catalogos', fn () => ['lugares' => Lugar::all(), 'categorias' => Categoria::all()]);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('events', EventController::class)->only(['store', 'update', 'destroy']);
    Route::post('events/{event}/registros', [RegistroController::class, 'store']);
    Route::delete('events/{event}/registros', [RegistroController::class, 'destroy']);
    Route::get('me', fn (Request $r) => $r->user()->perfil());
    Route::post('logout', function (Request $r) {
        $r->user()->currentAccessToken()->delete();
        return response()->noContent();
    });
    Route::get('usuarios', function (Request $r) {
        abort_unless($r->user()->tieneRol('administrador'), 403);
        return User::all()->map->perfil();
    });
    Route::post('usuarios/{user}/organizador', function (Request $r, User $user) {
        abort_unless($r->user()->tieneRol('administrador'), 403);
        $user->darRol('organizador');
        return $user->perfil();
    });
});
