<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        return EventResource::collection(Event::orderBy('event_date')->get());
    }

    public function show(Event $event)
    {
        return new EventResource($event);
    }

    public function store(StoreEventRequest $request)
    {
        $event = Event::create($request->validated() + ['creador_id' => $request->user()->id])->refresh();

        return (new EventResource($event))->response()->setStatusCode(201);
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return new EventResource($event->refresh());
    }

    public function destroy(Event $event)
    {
        abort_unless($event->puedeGestionar(request()->user()), 403);
        $event->delete();

        return response()->noContent();
    }
}
