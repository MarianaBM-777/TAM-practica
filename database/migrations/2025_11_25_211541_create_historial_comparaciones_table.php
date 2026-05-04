<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_comparaciones', function (Blueprint $table) {
            $table->id(); 
            $table->date('fecha');
            $table->string('detalle_comparacion', 100)->nullable();

        // FK hacia productos 
            $table->unsignedBigInteger('id_producto_1')->nullable();
            $table->foreign('id_producto_1')->references('id')->on('productos')->onDelete('cascade');

            $table->unsignedBigInteger('id_producto_2')->nullable();
            $table->foreign('id_producto_2')->references('id')->on('productos')->onDelete('cascade');

            $table->unsignedBigInteger('id_producto_3')->nullable();
            $table->foreign('id_producto_3')->references('id')->on('productos')->onDelete('cascade');

            // FK hacia usuarios
            $table->unsignedBigInteger('usuario_id');
            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('cascade');

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_comparaciones');
    }
};

