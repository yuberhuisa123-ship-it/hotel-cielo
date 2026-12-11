<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservacions', function (Blueprint $table) {
            $table->string('motivo_cancelacion')->nullable();
            $table->timestamp('cancelada_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservacions', function (Blueprint $table) {
            $table->dropColumn([
                'motivo_cancelacion',
                'cancelada_en',
            ]);
        });
    }
};