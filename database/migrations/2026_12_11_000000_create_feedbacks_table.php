<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('you_are', 50);
            $table->string('feedback_type', 50);
            $table->string('satisfaction', 50);
            $table->string('area', 100);
            $table->text('suggestions')->nullable();
            $table->boolean('consent_follow_up')->default(false);
            $table->text('comments')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
