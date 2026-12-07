<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informe_clinico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cita_id')->unique()->constrained('cita')->restrictOnDelete();
            $table->text('diagnostico');
            $table->text('procedimiento_realizado');
            $table->text('receta_medica')->nullable();
            $table->text('recomendaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informes_clinicos');
    }
};