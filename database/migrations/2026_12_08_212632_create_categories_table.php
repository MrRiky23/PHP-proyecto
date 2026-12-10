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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string("name")->unique();
            $table->string('description')->nullable();
            $table->enum('status', ['activo', 'inactivo'])->default('activo');
            $table->uuid("slug")->unique();
            $table->timestamps(); //TODO: create_at. update_at, delete_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
