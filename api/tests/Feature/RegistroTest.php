<?php

namespace Tests\Feature;

use App\Models\{Categoria, Event, Lugar};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistroTest extends TestCase
{
    use RefreshDatabase;

    public function test_inscribe_sin_repetir_y_respeta_el_cupo(): void
    {
        $event = Event::create([
            'title' => 'Taller', 'event_date' => '2030-01-15',
            'lugar_id' => Lugar::create(['nombre' => 'Aula', 'capacidad' => 1])->id,
            'categoria_id' => Categoria::create(['nombre' => 'Taller'])->id,
        ]);
        $this->postJson('/api/events', [])->assertUnauthorized();
        $url = "/api/events/{$event->id}/registros";
        $crear = fn ($c) => \App\Models\User::create(['name' => $c, 'email' => "$c@example.com", 'password' => 'Practica123']);
        \Laravel\Sanctum\Sanctum::actingAs($crear('ana'));
        $this->deleteJson("/api/events/{$event->id}")->assertForbidden();

        $this->postJson($url)->assertCreated();
        $this->postJson($url)->assertUnprocessable();
        \Laravel\Sanctum\Sanctum::actingAs($crear('luis'));
        $this->postJson($url)->assertUnprocessable();
        $this->assertDatabaseCount('registros', 1);
    }
}
