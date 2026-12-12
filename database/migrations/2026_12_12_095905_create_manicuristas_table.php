<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manicuristas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('celular', 20);
            $table->string('correo')->unique();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manicuristas');
    }
};