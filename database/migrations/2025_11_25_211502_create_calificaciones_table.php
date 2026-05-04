<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id(); 
            $table->string('estado', 100);
            $table->string('observacion', 100)->nullable();
            $table->integer('puntuacion');

           // FK hacia productos 
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');

            // FK hacia usuarios 
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
