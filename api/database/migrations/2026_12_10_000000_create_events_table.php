<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('activo')->default(true));

        Schema::create('lugares', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 120);
            $t->unsignedInteger('capacidad');
        });
        Schema::create('categorias', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 60)->unique();
        });
        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('categoria_id')->constrained('categorias');
            $t->foreignId('lugar_id')->constrained('lugares');
            $t->foreignId('creador_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('title', 120);
            $t->text('description')->nullable();
            $t->date('event_date');
            $t->string('estado', 20)->default('publicado');
            $t->timestamps();
        });
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 40)->unique();
        });
        Schema::create('usuario_rol', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('rol_id')->constrained('roles')->cascadeOnDelete();
            $t->primary(['user_id', 'rol_id']);
        });
        foreach (['registros', 'evento_organizador'] as $name) {
            Schema::create($name, function (Blueprint $t) {
                $t->id();
                $t->foreignId('event_id')->constrained()->cascadeOnDelete();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->unique(['event_id', 'user_id']);
            });
        }
        Schema::create('patrocinadores', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 120);
        });
        Schema::create('evento_patrocinador', function (Blueprint $t) {
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('patrocinador_id')->constrained('patrocinadores')->cascadeOnDelete();
            $t->primary(['event_id', 'patrocinador_id']);
        });
    }

    public function down(): void
    {
        foreach (['evento_patrocinador', 'patrocinadores', 'evento_organizador', 'registros', 'usuario_rol', 'roles', 'events', 'categorias', 'lugares'] as $name) {
            Schema::dropIfExists($name);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('activo'));
    }
};
