<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo', 64)->unique();
            $table->string('tipo', 80);
            $table->string('cliente', 150);
            $table->string('estado', 30);
            $table->date('fecha_entrega');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
