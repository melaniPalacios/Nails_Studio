<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_reserva', 20)->unique();
            $table->foreignId('servicio_id')
                ->constrained('servicios')
                ->restrictOnDelete();
            $table->foreignId('manicurista_id')
                ->constrained('manicuristas')
                ->restrictOnDelete();
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->decimal('precio', 10, 2);
            $table->unsignedSmallInteger('duracion_minutos');
            $table->string('cliente_nombre', 120);
            $table->string('cliente_celular', 20);
            $table->string('cliente_correo', 150);
            // Estados: 'activa' | 'cancelada' (cancelar libera el bloque horario)
            $table->string('estado', 20)->default('activa');
            $table->timestamps();

            $table->index(['manicurista_id', 'fecha', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
