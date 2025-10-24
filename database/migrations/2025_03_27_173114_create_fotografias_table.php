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
        Schema::create('fotografias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('ruta', 150);
            $table->enum('estado' , ['Inicial', 'Final']);
            $table->unsignedBigInteger('incidencia_id')->nullable();
            $table->foreign('incidencia_id')->references('id')->on('incidencias')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotografias');
    }
};
