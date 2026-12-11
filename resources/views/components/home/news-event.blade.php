{{--
    Homepage "Gallery Highlights": 10 landscape photos, 2 rows x 5 columns (phone: 2 columns), caption on each,
    click to open a full-size viewer (Alpine, loaded in the layout) with previous / next.
    Photos: from Admin > Manage Gallery when it has any (first 10 images of the latest galleries);
    otherwise the school's own photos below (public/facilities).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@props(['galleries' => collect()])

@php
    // Admin gallery photos (each gallery can hold several images)
    $photos = collect($galleries)->flatMap(fn ($g) => collect($g->image_path ?? [])
        ->filter(fn ($p) => $p && is_file(public_path($p)))
        ->map(fn ($p) => ['src' => asset($p), 'caption' => $g->alt_text ?: ($g->gallery_type ?: 'Gallery')]))
        ->take(10)->values();

    // Fallback: the school's own photos
    if ($photos->count() < 10) {
        $photos = collect([
            ['facilities/campus-1.jpg', 'Our Campus', '50% 50%'],
            ['facilities/dancing.jpg', 'Cultural Dance', '50% 40%'],
            ['facilities/karate.jpg', 'Karate', '50% 40%'],
            ['facilities/labrotart-1.jpg', 'Science Laboratory', '50% 35%'],
            ['facilities/smart-class.jpg', 'Smart Classes', '50% 50%'],
            ['facilities/library-1.jpg', 'Library Reading', '50% 50%'],
            ['facilities/activities-1.jpg', 'Planting Activity', '50% 55%'],
            ['facilities/painting.jpg', 'Art and Craft', '50% 40%'],
            ['facilities/computer-lab-2.jpg', 'Computer Lab', '50% 50%'],
            ['facilities/games.jpg', 'Indoor Games', '50% 60%'],
        ])->map(fn ($p) => ['src' => asset($p[0]), 'caption' => $p[1], 'pos' => $p[2]]);
    }

@endphp

<section id="gallery-highlights" class="w-full bg-white py-14 md:py-20"
    x-data="{ open: false, i: 0, photos: @js($photos->values()),
              show(n) { this.i = n; this.open = true },
              next() { this.i = (this.i + 1) % this.photos.length },
              prev() { this.i = (this.i - 1 + this.photos.length) % this.photos.length } }"
    @keydown.escape.window="open = false" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()">

    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">See and Feel It</p>
            <h2 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Gallery Highlights</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-5">
            @foreach ($photos as $n => $photo)
                <button type="button" @click="show({{ $n }})"
                    class="group relative overflow-hidden rounded-xl bg-slate-100 text-left aspect-[4/3] shadow-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                    <img src="{{ $photo['src'] }}" alt="{{ $photo['caption'] }}" loading="lazy"
                        style="object-position: {{ $photo['pos'] ?? '50% 50%' }}"
                        class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-110">
                    <span class="absolute inset-0 bg-gradient-to-t from-[#0045B5]/85 via-transparent to-transparent opacity-80 transition duration-300 group-hover:opacity-100"></span>
                    <span class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-3 sm:p-4">
                        <span class="text-sm font-semibold text-white sm:text-base">{{ $photo['caption'] }}</span>
                        <span class="flex h-8 w-8 shrink-0 translate-y-2 items-center justify-center rounded-full bg-yellow-400 text-xs text-[#0045B5] opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                            <i class="fas fa-expand"></i>
                        </span>
                    </span>
                </button>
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
        <figure class="max-h-full max-w-5xl">
            <img :src="photos[i].src" :alt="photos[i].caption" class="mx-auto max-h-[80vh] w-auto rounded-lg object-contain shadow-2xl">
            <figcaption class="mt-3 text-center text-sm text-white">
                <span x-text="photos[i].caption" class="font-semibold"></span>
                <span class="ml-2 text-white/60" x-text="(i + 1) + ' / ' + photos.length"></span>
            </figcaption>
        </figure>
        <button type="button" @click="next()" aria-label="Next photo"
            class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:right-6">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</section>
