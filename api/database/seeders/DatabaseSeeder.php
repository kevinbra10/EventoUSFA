<?php

namespace Database\Seeders;

use App\Models\{Categoria, Event, Lugar, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            // En producción solo se crea el administrador, con la contraseña definida en SEED_ADMIN_PASSWORD.
            if ($password = env('SEED_ADMIN_PASSWORD')) {
                User::firstOrCreate(['email' => 'admin@example.com'], ['name' => 'Administrador', 'password' => $password])->darRol('administrador');
            }
        } else {
            foreach (['administrador' => 'admin', 'organizador' => 'organizador', 'estudiante' => 'estudiante'] as $rol => $correo) {
                User::firstOrCreate(['email' => "$correo@example.com"], ['name' => ucfirst($rol), 'password' => 'Practica123'])->darRol($rol);
            }
        }

        foreach ([
            ['Feria de Tecnología', '2026-12-15', 'Auditorio principal', 200, 'Tecnología', 'Exposición de prototipos web, robótica y software de estudiantes.'],
            ['Diseño Web Adaptable y CSS3', '2026-12-18', 'Laboratorio de Cómputo 2', 30, 'Taller', 'Laboratorio práctico de CSS Grid, Flexbox y accesibilidad.'],
            ['Flujos Colaborativos con Git', '2026-12-21', 'Aula Magna B', 80, 'Conferencia', 'Buenas prácticas de control de versiones y despliegue.'],
            ['Charla de bienvenida', '2026-11-20', 'Sala B', 50, 'Charla', 'Presentación del semestre.'],
        ] as [$title, $date, $lugar, $capacidad, $categoria, $description]) {
            Event::firstOrCreate(['title' => $title], [
                'event_date' => $date,
                'description' => $description,
                'lugar_id' => Lugar::firstOrCreate(['nombre' => $lugar], ['capacidad' => $capacidad])->id,
                'categoria_id' => Categoria::firstOrCreate(['nombre' => $categoria])->id,
            ]);
        }
    }
}
