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
        Schema::create('achievers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('photo')->nullable(); // store image path
            $table->enum('type', ['academic', 'star']); // achiever type
            $table->string('class')->nullable(); // for academic achievers
            $table->string('session')->nullable(); // academic session
            $table->text('description')->nullable(); // details of achievement
            $table->string('event_details')->nullable(); // for star achievers
            $table->string('rank')->nullable(); // rank/position in event
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievers');
    }
};
