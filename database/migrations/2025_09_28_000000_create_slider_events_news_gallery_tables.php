<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('slider_img')) {
            Schema::create('slider_img', function (Blueprint $table) {
                $table->id();
                $table->string('slider_img');
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('school_event')) {
            Schema::create('school_event', function (Blueprint $table) {
                $table->id();
                $table->string('slider_img')->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->date('published_on')->nullable();
            });
        }

        if (!Schema::hasTable('hnews')) {
            Schema::create('hnews', function (Blueprint $table) {
                $table->id();
                $table->text('notice');
                $table->string('link')->nullable();
                $table->string('type', 5)->default('h'); // h = horizontal, v = vertical
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('galleries')) {
            Schema::create('galleries', function (Blueprint $table) {
                $table->id();
                $table->string('gallery_type')->nullable();
                $table->unsignedBigInteger('section_id')->nullable();
                $table->text('description')->nullable();
                $table->json('image_path')->nullable();
                $table->string('alt_text')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('hnews');
        Schema::dropIfExists('school_event');
        Schema::dropIfExists('slider_img');
    }
};
