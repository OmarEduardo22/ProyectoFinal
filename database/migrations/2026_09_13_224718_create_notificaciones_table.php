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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asistencia_id')
                ->constrained('asistencias')
                ->cascadeOnDelete();

            $table->foreignId('encargado_id')
                ->constrained('encargados')
                ->cascadeOnDelete();

            $table->string('telefono', 30);
            $table->string('tipo', 50)->default('entrada');

            $table->text('mensaje');

            $table->enum('estado', [
                'pendiente',
                'enviado',
                'fallido'
            ])->default('pendiente');

            $table->string('proveedor_id')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('enviado_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
