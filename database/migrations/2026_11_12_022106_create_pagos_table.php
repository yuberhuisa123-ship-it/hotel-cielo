<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reservacion_id')
                ->constrained('reservacions')
                ->restrictOnDelete();

            $table->string('codigo', 40)->unique();

            $table->decimal('monto', 10, 2);

            $table->enum('metodo_pago', [
                'efectivo',
                'tarjeta',
                'transferencia',
                'yape',
                'plin'
            ]);

            $table->enum('estado', [
                'pendiente',
                'completado',
                'fallido',
                'reembolsado'
            ])->default('pendiente');

            $table->string('referencia')->nullable();

            $table->text('observaciones')->nullable();

            $table->timestamp('fecha_pago')->nullable();

            $table->timestamps();

            $table->index(['reservacion_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};