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
        Schema::create('incidenca__materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incidencia_id')->nullable();
            $table->foreign('incidencia_id')->references('id')->on('incidencias')->onDelete('set null');
            $table->unsignedBigInteger('material_id')->nullable();
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('set null');
            $table->unsignedBigInteger('serializado_id')->nullable();
            $table->foreign('serializado_id')->references('id')->on('serializados')->onDelete('set null');
            $table->integer('cantidad');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidenca__materials');
    }
};
