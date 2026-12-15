<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Event galleries, one per topic. The photos were taken out of the event PDFs in public/gallery
 * and are kept in public/gallery/<folder>/. Safe to run again: each topic is updated, not duplicated.
 *
 *   php artisan db:seed --class=GallerySeeder
 */
class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // folder => [gallery type (topic), caption]; listed oldest first, so the last one shows first
        $topics = [
            'savan'         => ['Sawan', 'Sawan Celebration'],
            'rakshabandhan' => ['Raksha Bandhan', 'Raksha Bandhan Celebration'],
            'janmashtami'   => ['Janmashtami', 'Krishna Janmashtami Celebration'],
            'navratri'      => ['Navratri', 'Navratri Celebration'],
            'science'       => ['Science Fair', 'Science Fair and Art Exhibition'],
        ];

        $time = now()->subMinutes(count($topics));

        foreach ($topics as $folder => [$type, $caption]) {
            $dir = public_path("gallery/$folder");
            if (! File::isDirectory($dir)) {
                continue;
            }

            $images = collect(File::files($dir))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                ->map(fn ($f) => "gallery/$folder/" . $f->getFilename())
                ->sort()
                ->values()
                ->all();

            $gallery = Gallery::firstOrNew(['gallery_type' => $type]);
            $gallery->fill([
                'alt_text'    => $caption,
                'description' => $caption . ' at Sudarshan Central School',
                'image_path'  => $images,
            ]);
            $time = $time->addMinute();
            $gallery->created_at = $gallery->created_at ?? $time;
            $gallery->updated_at = $time;
            $gallery->save();
        }
    }
}
