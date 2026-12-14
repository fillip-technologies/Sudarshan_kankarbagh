<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Online admission registrations from /online-registration, listed in Admin > Admission Registrations.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no', 30)->unique();
            $table->string('session', 20);
            $table->string('class_applied', 30);

            // Student
            $table->string('student_name');
            $table->date('dob');
            $table->string('gender', 20);
            $table->string('aadhaar_no', 20)->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_class', 30)->nullable();

            // Parents / guardian
            $table->string('father_name');
            $table->string('father_occupation')->nullable();
            $table->string('mother_name');
            $table->string('mother_occupation')->nullable();
            $table->string('guardian_name')->nullable();

            // Contact
            $table->string('phone', 15);
            $table->string('alt_phone', 15)->nullable();
            $table->string('email')->nullable();
            $table->text('address');

            $table->boolean('transport_required')->default(false);
            $table->text('message')->nullable();

            // Admin side
            $table->string('status', 20)->default('New');
            $table->text('admin_note')->nullable();

            $table->timestamps();
            $table->index(['status', 'class_applied']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_registrations');
    }
};
