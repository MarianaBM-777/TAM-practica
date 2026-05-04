<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores_categorias', function (Blueprint $table) {
            $table->id();

            // FK hacia proveedores
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');

            // FK hacia categorias
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores_categorias');
    }
};
