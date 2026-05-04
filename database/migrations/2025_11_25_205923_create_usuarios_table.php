<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->integer('estado');
            $table->date('fecha_registro');
            $table->string('name', 100);
            $table->string('identificacion', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->string('user_name', 100)->unique();

            $table->foreignId('rol_id')->constrained('roles')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};

