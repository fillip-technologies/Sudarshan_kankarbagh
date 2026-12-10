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
        Schema::create('alumni_show', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('designation', 200)->nullable();
            $table->text('quote')->nullable();
            $table->string('photo')->nullable(); // store image path or URL
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_show');
    }
};
