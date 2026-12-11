<?php

namespace Database\Seeders;

use App\Models\{Categoria, Event, Lugar, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['administrador' => 'admin', 'organizador' => 'organizador', 'estudiante' => 'estudiante'] as $rol => $correo) {
            User::create(['name' => ucfirst($rol), 'email' => "$correo@example.com", 'password' => 'Practica123'])->darRol($rol);
        }
        foreach ([
            ['Feria de Tecnología', '2026-12-15', 'Auditorio principal', 200, 'Tecnología'],
            ['Diseño Web Adaptable y CSS3', '2026-12-18', 'Laboratorio de Cómputo 2', 30, 'Taller'],
            ['Flujos Colaborativos con Git', '2026-12-21', 'Aula Magna B', 80, 'Conferencia'],
            ['Charla de bienvenida', '2026-11-20', 'Sala B', 50, 'Charla'],
        ] as [$title, $date, $lugar, $capacidad, $categoria]) {
            Event::create([
                'title' => $title,
                'event_date' => $date,
                'lugar_id' => Lugar::create(['nombre' => $lugar, 'capacidad' => $capacidad])->id,
                'categoria_id' => Categoria::create(['nombre' => $categoria])->id,
            ]);
        }
    }
}
