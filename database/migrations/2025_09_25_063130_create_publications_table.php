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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['LITERATI', 'CAMPUS CHRONICLE', 'BLISS', 'NEWSLETTER']);
            $table->string('year');
            $table->string('month')->nullable(); // e.g. "January", "Feb-March", "Special Edition"
            $table->string('pdf_path'); // store path of uploaded file
            $table->timestamps();

            $table->unique(['type', 'year', 'month']); // prevent duplicate uploads
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
