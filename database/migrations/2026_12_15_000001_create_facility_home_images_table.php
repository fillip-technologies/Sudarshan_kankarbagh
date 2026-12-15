<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_home_images', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('home_image');
            $table->string('home_pos', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_home_images');
    }
};
