
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reembolsos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pago_id')
                ->constrained('pagos')
                ->restrictOnDelete();

            $table->string('codigo', 40)->unique();

            $table->decimal('monto', 10, 2);

            $table->string('motivo', 500);

            $table->enum('metodo_reembolso', [
                'efectivo',
                'transferencia',
                'tarjeta',
                'yape',
                'plin'
            ]);

            $table->string('referencia')->nullable();

            $table->enum('estado', [
                'pendiente',
                'completado',
                'fallido'
            ])->default('pendiente');

            $table->timestamp('fecha_reembolso')->nullable();

            $table->foreignId('administrador_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->index(['pago_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reembolsos');
    }
};
