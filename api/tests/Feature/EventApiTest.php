<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = \App\Models\User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'Practica123']);
        $admin->darRol('administrador');
        \Laravel\Sanctum\Sanctum::actingAs($admin);
        $this->data = [
            'title' => 'Feria', 'event_date' => '2026-12-15',
            'lugar_id' => \App\Models\Lugar::create(['nombre' => 'Auditorio', 'capacidad' => 100])->id,
            'categoria_id' => \App\Models\Categoria::create(['nombre' => 'Taller'])->id,
        ];
    }

    public function test_lista_y_detalle(): void
    {
        $event = Event::create($this->data);
        $this->getJson('/api/events')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/events/{$event->id}")->assertOk()->assertJsonPath('data.title', 'Feria');
    }

    public function test_crea(): void
    {
        $this->postJson('/api/events', $this->data)->assertCreated();
        $this->assertDatabaseHas('events', ['title' => 'Feria']);
    }

    public function test_actualiza_con_put_y_patch(): void
    {
        $event = Event::create($this->data);
        $this->putJson("/api/events/{$event->id}", ['title' => 'Nuevo'] + $this->data)->assertOk();
        $this->patchJson("/api/events/{$event->id}", ['description' => 'Cambio'])->assertOk();
        $this->assertDatabaseHas('events', ['title' => 'Nuevo', 'description' => 'Cambio']);
    }

    public function test_elimina(): void
    {
        $event = Event::create($this->data);
        $this->deleteJson("/api/events/{$event->id}")->assertNoContent();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_responde_404(): void
    {
        $this->getJson('/api/events/999')->assertNotFound();
        $this->patchJson('/api/events/999', ['title' => 'X'])->assertNotFound();
        $this->deleteJson('/api/events/999')->assertNotFound();
    }

    public function test_responde_422_sin_cambiar_la_base(): void
    {
        $this->postJson('/api/events', [])->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'event_date', 'lugar_id', 'categoria_id']);
        $this->assertDatabaseCount('events', 0);
        $event = Event::create($this->data);
        $this->patchJson("/api/events/{$event->id}", ['title' => ''])->assertUnprocessable();
        $this->assertDatabaseHas('events', ['title' => 'Feria']);
    }
}
