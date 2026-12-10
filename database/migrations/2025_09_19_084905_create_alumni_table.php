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
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->enum('gender', ['Male', 'Female', 'Other', 'Prefer not to say'])->nullable();
            $table->string('admission_number')->unique()->nullable();
            $table->string('last_class_studied')->nullable();
            $table->string('batch')->nullable();
            $table->string('section')->nullable();
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('contact_number', 30);
            $table->string('linkedin_profile', 500)->nullable();
            $table->text('current_address');
            $table->date('date_of_birth');
            $table->enum('current_status', ['Employed', 'Studying', 'Entrepreneur', 'Unemployed', 'Other'])->nullable();
            $table->string('college')->nullable();
            $table->string('degree_pursued')->nullable();
            $table->year('year_of_passing')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
