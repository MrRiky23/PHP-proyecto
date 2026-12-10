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
        Schema::create('books', function (Blueprint $table) {
            $table->id('identificador');
            $table->string('title');
            $table->string('isbn')->unique();
            $table->foreignId('author_id')->constrained('authors', 'identificador');
            $table->text('synopsis')->nullable();
            $table->integer('pages')->nullable();
            $table->year('publication_year')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->enum('state', ['active', 'inactive'])->default('active');
            $table->uuid('slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
