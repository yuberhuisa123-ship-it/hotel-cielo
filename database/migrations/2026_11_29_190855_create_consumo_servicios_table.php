
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumo_servicios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reservacion_id')
                ->constrained('reservacions')
                ->restrictOnDelete();

            $table->foreignId('servicio_id')
                ->constrained('servicios')
                ->restrictOnDelete();

            $table->unsignedInteger('cantidad')->default(1);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);

            $table->text('observaciones')->nullable();

            $table->enum('estado', [
                'pendiente',
                'cobrado',
                'cancelado',
            ])->default('pendiente');

            $table->foreignId('registrado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['reservacion_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumo_servicios');
    }
};
