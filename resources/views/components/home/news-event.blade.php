{{--
    Homepage "Gallery Highlights": one tile per event (newest 6 events from Admin > Manage Gallery, grouped by gallery type).
    Each tile = cover photo + navy panel with the event name and a "View More" button (opens /gallery-view on that event).
    Desktop: 2 events per row; tablet/phone: 1 per row. Clicking a cover photo opens that event's photos in a full-size viewer.
    Falls back to the school's own photos (resources/data/gallery.php) when there are no admin gallery photos.
    Master Poppins font, navy / blue #0045B5 / white / yellow.
--}}
@props(['galleries' => collect()])

@php
    // Admin gallery photos grouped by event (gallery type), newest event first
    $events = collect($galleries)
        ->groupBy(fn ($g) => trim($g->gallery_type ?: 'Gallery'))
        ->map(function ($items, $type) {
            $photos = $items->flatMap(fn ($g) => collect($g->image_path ?? [])
                ->filter(fn ($p) => $p && is_file(public_path($p)))
                ->map(fn ($p) => ['src' => asset($p), 'caption' => $g->alt_text ?: $type]))->values();
            $title = $items->count() === 1 && $items->first()->alt_text ? $items->first()->alt_text : $type;
            return ['type' => $type, 'title' => $title, 'photos' => $photos];
        })
        ->filter(fn ($e) => $e['photos']->isNotEmpty())
        ->take(6)->values();

    // Fallback: the school's own photos
    if ($events->isEmpty()) {
        $events = collect(include resource_path('data/gallery.php'))
            ->map(fn ($list, $type) => ['type' => $type, 'title' => $type, 'photos' => collect($list)
                ->filter(fn ($p) => is_file(public_path($p[0])))
                ->map(fn ($p) => ['src' => asset($p[0]), 'caption' => $p[1]])->values()])
            ->filter(fn ($e) => $e['photos']->isNotEmpty())
            ->take(6)->values();
    }
@endphp

<section id="gallery-highlights" class="w-full bg-white py-14 md:py-20"
    x-data="{ open: false, i: 0, photos: [], events: @js($events->map(fn ($e) => $e['photos'])),
              show(e) { this.photos = this.events[e]; this.i = 0; this.open = true },
              next() { this.i = (this.i + 1) % this.photos.length },
              prev() { this.i = (this.i - 1 + this.photos.length) % this.photos.length } }"
    @keydown.escape.window="open = false" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()">

    <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">See and Feel It</p>
            <h2 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Gallery Highlights</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        {{-- Event tiles: photo | navy panel --}}
        <div class="mt-10 grid grid-cols-1 overflow-hidden rounded-xl shadow-lg lg:grid-cols-2">
            @foreach ($events as $n => $event)
                <div class="grid grid-cols-2 border-b border-white/10 bg-[#0F2147]">
                    <button type="button" @click="show({{ $n }})" aria-label="Open {{ $event['title'] }} photos"
                        class="group relative aspect-[16/10] overflow-hidden bg-slate-200 focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-yellow-400">
                        <img src="{{ $event['photos'][0]['src'] }}" alt="{{ $event['title'] }}" loading="lazy" decoding="async"
                            class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute inset-0 flex items-center justify-center bg-[#0F2147]/0 transition duration-300 group-hover:bg-[#0F2147]/40">
                            <i class="fas fa-expand text-xl text-white opacity-0 transition group-hover:opacity-100"></i>
                        </span>
                    </button>
                    <div class="flex min-w-0 flex-col items-center justify-center gap-3 px-3 py-4 text-center sm:gap-5 sm:px-6">
                        <h3 class="text-sm font-medium leading-snug text-white sm:text-lg lg:text-xl">{{ $event['title'] }}</h3>
                        <a href="{{ url('gallery-view') . '?category=' . urlencode($event['type']) }}"
                            class="inline-flex items-center gap-1.5 border border-white px-3 py-1.5 text-xs font-medium uppercase tracking-wide text-white transition hover:border-yellow-400 hover:bg-yellow-400 hover:text-[#0F2147] sm:px-4 sm:py-2 sm:text-sm">
                            View More <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ url('gallery-view') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-[#0045B5] px-7 py-3 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                View Full Gallery <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>

    {{-- Full-size viewer --}}
    <div x-show="open" x-transition.opacity x-cloak style="display: none"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4" @click.self="open = false">
        <button type="button" @click="open = false" aria-label="Close"
            class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-xl text-white hover:bg-yellow-400 hover:text-[#0045B5]">
            <i class="fas fa-xmark"></i>
        </button>
        <button type="button" @click="prev()" aria-label="Previous photo"
            class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:left-6">
            <i class="fas fa-chevron-left"></i>
        </button>
        <figure class="max-h-full max-w-5xl" x-show="photos.length">
            <img :src="photos[i]?.src" :alt="photos[i]?.caption" class="mx-auto max-h-[80vh] w-auto rounded-lg object-contain shadow-2xl">
            <figcaption class="mt-3 text-center text-sm text-white">
                <span x-text="photos[i]?.caption" class="font-semibold"></span>
                <span class="ml-2 text-white/60" x-text="(i + 1) + ' / ' + photos.length"></span>
            </figcaption>
        </figure>
        <button type="button" @click="next()" aria-label="Next photo"
            class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:right-6">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</section>
