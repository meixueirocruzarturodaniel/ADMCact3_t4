<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delito_pinko', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delito_id')->constrained('delitos')->onDelete('cascade');
            $table->foreignId('pinko_id')->constrained('pinkos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delito_pinko');
    }
};