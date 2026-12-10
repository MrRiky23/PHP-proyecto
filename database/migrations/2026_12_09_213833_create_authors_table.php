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
        Schema::create('authors', function (Blueprint $table) {
            $table->id('identificador');
            $table->string('name');
            $table->string('last_name');
            $table->string('nationality')->nullable();
            $table->date('birth_date')->nullable();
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
        Schema::dropIfExists('authors');
    }
};
