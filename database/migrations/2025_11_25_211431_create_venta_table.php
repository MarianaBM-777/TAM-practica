<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id(); 

            $table->integer('cod_factura')->unique();
            $table->date('fecha');
            $table->string('canal_venta', 100);
            $table->float('valor', 10, 2);

            // FK hacia usuarios 
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
