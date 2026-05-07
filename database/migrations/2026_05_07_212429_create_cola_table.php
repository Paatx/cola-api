<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cola', function (Blueprint $table) {
            $table->id();
            $table->foreignId('negocio_id')->constrained('negocios')->onDelete('cascade');
            $table->foreignId('zona_id')->nullable()->constrained('zonas')->onDelete('set null');
            $table->string('nombre');
            $table->string('telefono');
            $table->integer('num_personas');
            $table->enum('estado', ['esperando', 'avisado', 'sentado', 'cancelado', 'no_show'])->default('esperando');
            $table->integer('posicion')->nullable();
            $table->integer('tiempo_espera_estimado')->nullable();
            $table->timestampTz('avisado_en')->nullable();
            $table->timestampTz('finalizado_en')->nullable();
            $table->timestamps();

            $table->index(['negocio_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cola');
    }
};
