<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservacions', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 30)->unique();

            $table->foreignId('huesped_id')
                  ->constrained('huespedes')
                  ->restrictOnDelete();

            $table->foreignId('habitacion_id')
                  ->constrained('habitacions')
                  ->restrictOnDelete();

            $table->date('fecha_entrada');

            $table->date('fecha_salida');

            $table->unsignedInteger('cantidad_huespedes');

            $table->decimal('precio_noche', 10, 2);

            $table->decimal('total', 10, 2);

            $table->enum('estado', [
                'pendiente',
                'confirmada',
                'cancelada',
                'en_curso',
                'finalizada',
                'no_show'
            ])->default('pendiente');

            $table->enum('metodo_pago', [
                'en_linea',
                'en_hotel'
            ]);

            $table->enum('estado_pago', [
                'pendiente',
                'pagado',
                'reembolsado'
            ])->default('pendiente');

            $table->enum('estado_garantia', [
                'no_requerida',
                'pendiente',
                'garantizada',
                'fallida'
            ])->default('no_requerida');

            $table->string('referencia_garantia')->nullable();

            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->index(['fecha_entrada', 'fecha_salida']);
            $table->index(['habitacion_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservacions');
    }
};