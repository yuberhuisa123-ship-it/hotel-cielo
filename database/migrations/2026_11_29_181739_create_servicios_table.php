<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('descripcion', 500)->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->enum('tipo_cobro', [
                'gratuito',
                'por_uso',
                'por_noche',
                'por_reservacion'
            ])->default('gratuito');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};