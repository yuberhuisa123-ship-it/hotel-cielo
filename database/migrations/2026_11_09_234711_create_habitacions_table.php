<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitacions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tipo_habitacion_id')
                  ->constrained('tipo_habitacions')
                  ->restrictOnDelete();

            $table->string('numero', 10)->unique();

            $table->unsignedInteger('piso');

            $table->text('descripcion')->nullable();

            $table->enum('estado', [
                'disponible',
                'ocupada',
                'limpieza',
                'mantenimiento'
            ])->default('disponible');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitacions');
    }
};