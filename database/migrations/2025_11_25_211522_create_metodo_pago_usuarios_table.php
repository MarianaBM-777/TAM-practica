<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metodo_pago_usuarios', function (Blueprint $table) {
            $table->id(); 
            $table->string('nombre', 100);
            $table->string('descripcion', 100)->nullable();

            // FK hacia usuarios 
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metodo_pago_usuarios');
    }
};
