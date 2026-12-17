<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UsuariosTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $n, string $rol = 'estudiante'): User
    {
        $u = User::create(['name' => $n, 'email' => "$n@example.com", 'password' => 'Practica123']);
        $u->darRol($rol);

        return $u;
    }

    public function test_el_admin_cambia_roles_y_el_estudiante_no_puede(): void
    {
        $admin = $this->usuario('root', 'administrador');
        $ana = $this->usuario('ana');

        Sanctum::actingAs($ana);
        $this->getJson('/api/usuarios')->assertForbidden();
        $this->putJson("/api/usuarios/{$ana->id}/rol", ['rol' => 'administrador'])->assertForbidden();

        Sanctum::actingAs($admin);
        $this->putJson("/api/usuarios/{$ana->id}/rol", ['rol' => 'organizador'])->assertOk();
        $this->assertTrue($ana->fresh()->tieneRol('organizador'));
        $this->putJson("/api/usuarios/{$ana->id}/rol", ['rol' => 'estudiante'])->assertOk();
        $this->assertFalse($ana->fresh()->tieneRol('organizador'));
        $this->putJson("/api/usuarios/{$ana->id}/rol", ['rol' => 'inventado'])->assertUnprocessable();
        $this->putJson("/api/usuarios/{$admin->id}/rol", ['rol' => 'estudiante'])->assertUnprocessable();
    }

    public function test_cuenta_desactivada_no_puede_entrar(): void
    {
        $admin = $this->usuario('root', 'administrador');
        $ana = $this->usuario('ana');
        Sanctum::actingAs($admin);

        $this->patchJson("/api/usuarios/{$ana->id}/activo", ['activo' => false])->assertOk();
        $this->postJson('/api/login', ['email' => 'ana@example.com', 'password' => 'Practica123'])->assertForbidden();
        $this->patchJson("/api/usuarios/{$admin->id}/activo", ['activo' => false])->assertUnprocessable();

        $this->patchJson("/api/usuarios/{$ana->id}/activo", ['activo' => true])->assertOk();
        $this->postJson('/api/login', ['email' => 'ana@example.com', 'password' => 'Practica123'])->assertOk();
    }
}
