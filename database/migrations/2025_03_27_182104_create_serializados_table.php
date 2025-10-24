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
        Schema::create('serializados', function (Blueprint $table) {
            $table->id();
            $table->string('serie', 100)->unique();
            $table->dateTime('fecha');
            $table->enum('estado', ['bodega','instalado', 'dañado', 'devuelto', 'vendido']);
            $table->unsignedBigInteger('material_id')->nullable();
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serializados');
    }
};
