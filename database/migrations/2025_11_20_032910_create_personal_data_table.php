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
        Schema::create('personal_data', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('title')->nullable();
        $table->string('email');
        $table->string('photo_path')->nullable(); // Untuk menyimpan nama file foto
        $table->text('summary')->nullable();
        $table->string('phone')->nullable();
        $table->string('address')->nullable();
        $table->string('birth_date')->nullable();
        $table->string('nationality')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('github')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_data');
    }
};
