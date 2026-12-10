<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The original migrations created `enenquiries` with only id + timestamps and
 * `publications` without `cover_image`, but the models/controllers use these columns.
 * Adds them only when missing, so it is safe on any database.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('enenquiries')) {
            Schema::table('enenquiries', function (Blueprint $table) {
                if (!Schema::hasColumn('enenquiries', 'student_name'))     $table->string('student_name');
                if (!Schema::hasColumn('enenquiries', 'mobile_number'))    $table->string('mobile_number', 20);
                if (!Schema::hasColumn('enenquiries', 'father_name'))      $table->string('father_name');
                if (!Schema::hasColumn('enenquiries', 'mother_name'))      $table->string('mother_name');
                if (!Schema::hasColumn('enenquiries', 'class'))            $table->string('class', 50);
                if (!Schema::hasColumn('enenquiries', 'current_location')) $table->string('current_location');
                if (!Schema::hasColumn('enenquiries', 'message'))          $table->text('message');
            });
        }

        if (Schema::hasTable('publications') && !Schema::hasColumn('publications', 'cover_image')) {
            Schema::table('publications', function (Blueprint $table) {
                $table->string('cover_image')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Intentionally left empty: these columns are required by the application.
    }
};
