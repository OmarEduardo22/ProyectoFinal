<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estudiante_encargado', function (Blueprint $table) {
            $table->id();

            $table->foreignId('estudiante_id')
                ->constrained('estudiantes')
                ->cascadeOnDelete();

            $table->foreignId('encargado_id')
                ->constrained('encargados')
                ->cascadeOnDelete();

            $table->string('parentesco', 50);
            $table->boolean('principal')->default(false);

            $table->timestamps();

            $table->unique(['estudiante_id', 'encargado_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiante_encargado');
    }
};
