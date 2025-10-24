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
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_creacion');
            $table->dateTime('fecha_finalizacion')->nullable();
            $table->string('numero_incidencia', 50)->unique(); // nuemro de orden generada por el sistema
            $table->string('orden_trabajo', 50)->nullable(); // numero de orden de trabajo que generae la empresa
            $table->text('descripcion');
            $table->enum('prioridad', ['baja', 'media', 'alta'])->nullable();
            $table->enum('estado', ['pendiente', 'iniciada', 'finalizado','cancelada','suspendida'])->default('pendiente');
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 11, 7)->nullable();
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('set null');
            $table->unsignedBigInteger('tipoIncidencia_id')->nullable();
            $table->foreign('tipoIncidencia_id')->references('id')->on('tipo_incidencias')->onDelete('set null');
            $table->unsignedBigInteger('tecnico_id')->nullable();
            $table->foreign('tecnico_id')->references('id')->on('tecnicos')->onDelete('set null');
            $table->unsignedBigInteger('solucion_id')->nullable();
            $table->foreign('solucion_id')->references('id')->on('solucions')->onDelete('set null');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidencias');
    }
};
