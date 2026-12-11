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
        Schema::create('libros', function (Blueprint $table) {
            $table->id('identificador');
            $table->string('titulo');
            $table->string('isbn')->unique();
            $table->foreignId('autor_id')->constrained('autores', 'identificador');
            $table->text('sinopsis')->nullable();
            $table->integer('paginas')->nullable();
            $table->year('anio_publicacion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->integer('existencias')->default(0);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->uuid('slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
