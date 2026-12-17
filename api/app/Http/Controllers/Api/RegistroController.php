<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class RegistroController extends Controller
{
    public function index(Request $request, Event $event)
    {
        abort_unless($event->puedeGestionar($request->user()), 403);

        return $event->inscritos()->orderBy('name')->get(['users.id', 'name', 'email']);
    }

    public function store(Request $request, Event $event)
    {
        $id = $request->user()->id;
        abort_if($event->event_date->toDateString() < now('America/La_Paz')->toDateString(), 422, 'El evento ya pasó.');
        abort_if($event->inscritos()->where('users.id', $id)->exists(), 422, 'Ya estás inscrito.');
        abort_if($event->inscritos()->count() >= $event->lugar->capacidad, 422, 'Ya no quedan cupos.');
        $event->inscritos()->attach($id);

        return response()->json(['message' => 'Inscripción registrada.'], 201);
    }

    public function destroy(Request $request, Event $event)
    {
        $event->inscritos()->detach($request->user()->id);

        return response()->noContent();
    }
}
