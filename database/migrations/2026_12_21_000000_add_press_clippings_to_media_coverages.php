<?php

use Database\Seeders\MediaCoverageSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the 9 newspaper clippings (title, date, description) to Admin > Manage Media Coverage,
 * so they exist on the live site after `php artisan migrate`. If the photo files in
 * public/press-clippings/ are not uploaded, the admin shows "Image needed" on those entries:
 * open Edit and upload the clipping there. The website only shows entries that have their image.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new MediaCoverageSeeder())->run();
    }

    public function down(): void
    {
        DB::table('media_coverages')->where('image', 'like', 'press-clippings/%')->delete();
    }
};
