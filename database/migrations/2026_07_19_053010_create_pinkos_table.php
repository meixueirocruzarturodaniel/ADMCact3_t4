<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
    {
        Schema::create('pinkos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nivel_de_agresividad');
            $table->string('imagen')->nullable(); // NUEVA COLUMNA
            $table->foreignId('dueno_id')->constrained('duenos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinkos');
    }
};