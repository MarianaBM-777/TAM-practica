<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_venta', function (Blueprint $table) {
            $table->id(); 
            $table->integer('cantidad');
            $table->float('valor', 10, 2);

            // FK hacia ventas 
            $table->foreignId('venta_id')->constrained('ventas')->onDelete('cascade');

            // FK hacia productos 
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_venta');
    }
};
