<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Puts all event galleries into the database (photos: public/gallery/<folder>/<folder>-NN.jpg), so they
 * show in Admin > Manage Gallery, on /gallery-view and in the homepage Gallery Highlights.
 * Only adds events that are missing; galleries that already exist are never changed. Safe to run again.
 *
 * The homepage shows the 6 newest events: Sports Day first, Summer Camp second. The festivals at the
 * bottom are dated just before Sawan, so they show on /gallery-view only.
 *
 *   php artisan db:seed --class=EventGallerySeeder --force
 */
class EventGallerySeeder extends Seeder
{
    public function run(): void
    {
        // Older events (already there on most installs)
        $this->add('savan', 'Sawan', 'Sawan Mahotsav', Carbon::parse('2026-12-15 08:32:02'));
        $this->add('rakshabandhan', 'Raksha Bandhan', 'Raksha Bandhan Celebration', Carbon::parse('2026-12-15 08:33:02'));
        $this->add('janmashtami', 'Janmashtami', 'Krishna Janmashtami Celebration', Carbon::parse('2026-12-15 08:34:02'));
        $this->add('navratri', 'Navratri', 'Navratri Celebration', Carbon::parse('2026-12-15 08:35:02'));
        $this->add('science', 'Science Fair', 'Science Fair and Art Exhibition', Carbon::parse('2026-12-15 08:36:02'));

        // Newest: first two tiles on the homepage, always after whatever is there now
        $newest = Carbon::parse(max(now()->toDateTimeString(), (string) Gallery::max('created_at')));
        $this->add('summer-camp', 'Summer Camp', 'Summer Camp 2026', $newest->copy()->addMinute(),
            'Summer Camp 2026: pool party, fun and games, movie day, art and craft.');
        $this->add('sports-day', 'Sports Day', 'Sports Day', $newest->copy()->addMinutes(2));

        // Gallery page only: dated just before Sawan, newest first
        $date = Gallery::where('gallery_type', 'Sawan')->oldest()->first()?->created_at
            ?? Carbon::parse('2026-12-15 08:32:02');
        foreach ([
            'chhath-puja' => ['Chhath Puja', 'Chhath Puja Celebration'],
            'diwali'      => ['Diwali', 'Diwali Celebration'],
            'soop'        => ['Soop Celebration', 'Soop Celebration'],
            'diya'        => ['Diya Celebration', 'Diya Celebration'],
        ] as $folder => [$type, $caption]) {
            $date = $date->copy()->subMinute();
            $this->add($folder, $type, $caption, $date);
        }
    }

    private function add(string $folder, string $type, string $caption, $date, ?string $description = null): void
    {
        if (Gallery::where('gallery_type', $type)->exists()) {
            $this->command?->line("$type: already there, not changed");
            return;
        }

        $images = collect(glob(public_path("gallery/$folder/$folder-*.jpg")))
            ->map(fn ($f) => "gallery/$folder/" . basename($f))
            ->sort()->values()->all();

        if (! $images) {
            $this->command?->warn("$type: no photos in public/gallery/$folder, skipped");
            return;
        }

        $gallery = new Gallery([
            'gallery_type' => $type,
            'alt_text'     => $caption,
            'description'  => $description ?? $caption . ' at Sudarshan Central School',
            'image_path'   => $images,
        ]);
        $gallery->created_at = $date;
        $gallery->updated_at = $date;
        $gallery->save();
        $this->command?->info("$type: added with " . count($images) . ' photos');
    }
}
