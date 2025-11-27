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

        Schema::create('fechas_subtemas', function (Blueprint $table) {
            $table->id();
            $table->string('no_de_unidad', 10)->nullable();
            $table->string('no_de_subtema', 15)->nullable();
            $table->string('materia', 20)->nullable();
            $table->string('grupo', 4)->nullable();
            $table->string('periodo', 6)->nullable();
            $table->string('rfc', 13)->nullable();
            $table->date('fec_inicial_programada_periodo')->nullable();
            $table->date('fec_final_programada_periodo')->nullable();
            $table->date('fecha_inicio_real')->nullable();
            $table->date('fecha_final_real')->nullable();
            $table->date('fecha_inicial_real_programada_periodo')->nullable();
            $table->date('fecha_final_real_programada_periodo')->nullable();

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fechas_subtemas');
    }
};
