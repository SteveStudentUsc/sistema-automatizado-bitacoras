<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacoras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha');
            $table->string('turno', 20);
            $table->string('tipo', 30);
            $table->string('titulo', 120);
            $table->text('descripcion');
            $table->string('estado', 20)->default('abierta');
            $table->timestamps();

            // Evita registros duplicados del mismo equipo, fecha, turno y titulo.
            $table->unique(['equipo_id', 'fecha', 'turno', 'titulo'], 'bitacoras_duplicado_unique');
            $table->index(['fecha', 'estado']);
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacoras');
    }
};
