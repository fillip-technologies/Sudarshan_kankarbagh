<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_coverages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('media_name')->nullable();
            $table->date('published_date')->nullable();
            $table->text('description')->nullable();
            $table->string('image');
            $table->string('link', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_coverages');
    }
};
