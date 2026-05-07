<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cola_id')->constrained('cola')->onDelete('cascade');
            $table->enum('tipo', ['confirmacion', 'actualizacion', 'aviso_mesa', 'cancelacion']);
            $table->text('mensaje');
            $table->enum('estado', ['enviado', 'fallido'])->default('enviado');
            $table->jsonb('respuesta_proveedor')->nullable();
            $table->timestampTz('enviado_en')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};