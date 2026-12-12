<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jornadas_laborales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('manicurista_id')
                ->constrained('manicuristas')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('dia_semana');

            $table->time('hora_inicio');

            $table->time('hora_fin');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jornadas_laborales');
    }
};
