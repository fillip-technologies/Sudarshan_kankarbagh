@extends('layouts.app')

{{--
    Gallery page (/gallery-view).
    Photos: Admin > Manage Gallery (grouped by gallery type) when it has any photos;
    otherwise the school's own photos from resources/data/gallery.php.
    Category buttons filter on the page; clicking a photo opens a full-size viewer (previous / next, arrow keys, Esc).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}

@php
    // 1) Admin gallery photos, grouped by gallery type
    $adminGroups = \App\Models\Gallery::orderByDesc('created_at')->get()
        ->groupBy(fn ($g) => trim($g->gallery_type ?: 'Gallery'))
        ->map(fn ($items) => $items->flatMap(function ($g) {
            $paths = is_array($g->image_path) ? $g->image_path : (json_decode($g->image_path ?? '', true) ?: []);
            return collect($paths)
                ->filter(fn ($p) => $p && is_file(public_path($p)))
                ->map(fn ($p) => ['src' => asset($p), 'caption' => $g->alt_text ?: $g->gallery_type, 'pos' => '50% 50%']);
        })->values())
        ->filter(fn ($photos) => $photos->isNotEmpty());

    // 2) Fallback: the school's own photos
    $groups = $adminGroups->isNotEmpty()
        ? $adminGroups
        : collect(include resource_path('data/gallery.php'))->map(fn ($photos) => collect($photos)
            ->filter(fn ($p) => is_file(public_path($p[0])))
            ->map(fn ($p) => ['src' => asset($p[0]), 'caption' => $p[1], 'pos' => $p[2]])->values());

    // One flat list for the viewer; each photo knows its category
    $all = $groups->flatMap(fn ($photos, $cat) => $photos->map(fn ($p) => $p + ['cat' => $cat]))->values();
    $banner = 'facilities/campus-1.jpg';
@endphp

@section('title', 'Gallery | Sudarshan Central School, Kankarbagh, Patna')
@section('meta_description', 'Photos of Sudarshan Central School, Kankarbagh, Patna: our campus, classrooms, laboratories, library, activities, sports and cultural events.')

@section('meta')
    <link rel="canonical" href="{{ url('gallery-view') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Gallery | Sudarshan Central School" />
    <meta property="og:description" content="Photos of our campus, classrooms, activities, sports and cultural events." />
    <meta property="og:url" content="{{ url('gallery-view') }}" />
    <meta property="og:image" content="{{ asset($banner) }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    <x-layout.nav page="Gallery" :banner="'/' . $banner" />

    <section class="w-full bg-[#F5F8FD] py-12 md:py-16"
        x-data="{
            cat: @js($groups->has(request('category')) ? request('category') : 'All'), {{-- opens on ?category=... (homepage "View More") --}}
            page: 1,
            perPage: 12,
            photos: @js($all),
            open: false, i: 0,
            get list() { return this.cat === 'All' ? this.photos : this.photos.filter(p => p.cat === this.cat) },
            get totalPages() { return Math.max(1, Math.ceil(this.list.length / this.perPage)) },
            get paged() { const start = (this.page - 1) * this.perPage; return this.list.slice(start, start + this.perPage) },
            setCat(name) { this.cat = name; this.page = 1 },
            go(p) {
                if (p < 1 || p > this.totalPages) return;
                this.page = p;
                this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            },
            showPaged(n) { this.show((this.page - 1) * this.perPage + n) },
            show(n) { this.i = n; this.open = true; document.body.style.overflow = 'hidden' },
            close() { this.open = false; document.body.style.overflow = '' },
            next() { this.i = (this.i + 1) % this.list.length },
            prev() { this.i = (this.i - 1 + this.list.length) % this.list.length }
        }"
        @keydown.escape.window="open && close()" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()">

        <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">See and Feel It</p>
                <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Our Gallery</h1>
                <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
                <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                    Moments from our campus, classrooms, activities, sports and celebrations.
                </p>
            </div>

            @if ($all->isEmpty())
                <p class="mt-12 text-center text-slate-500">Photos will be added soon.</p>
            @else
                {{-- Category filter --}}
                <div class="mt-8 flex flex-wrap justify-center gap-2 sm:gap-3">
                    @foreach (collect(['All' => $all->count()])->merge($groups->map->count()) as $name => $count)
                        <button type="button" @click="setCat(@js($name))"
                            :class="cat === @js($name) ? 'bg-[#0045B5] text-white border-[#0045B5] shadow-md' : 'bg-white text-[#0045B5] border-slate-200 hover:border-[#0045B5]'"
                            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition">
                            {{ $name }}
                            <span :class="cat === @js($name) ? 'bg-yellow-400 text-[#0045B5]' : 'bg-[#F5F8FD] text-slate-500'"
                                class="rounded-full px-2 py-0.5 text-xs">{{ $count }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Photos --}}
                <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
                    <template x-for="(p, n) in paged" :key="((page - 1) * perPage + n) + '-' + p.src">
                        <button type="button" @click="showPaged(n)"
                            class="group relative aspect-[4/3] overflow-hidden rounded-xl bg-slate-200 text-left shadow-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                            <img :src="p.src" :alt="p.caption" loading="lazy" :style="'object-position:' + p.pos"
                                class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-110">
                            <span class="absolute inset-0 bg-gradient-to-t from-[#0045B5]/85 via-transparent to-transparent opacity-80 transition group-hover:opacity-100"></span>
                            <span class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-3 sm:p-4">
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-snug text-white sm:truncate sm:text-base" x-text="p.caption"></span>
                                    <span class="block text-[10px] uppercase tracking-wider text-yellow-300 sm:text-[11px]" x-text="p.cat"></span>
                                </span>
                                <span class="flex h-8 w-8 shrink-0 translate-y-2 items-center justify-center rounded-full bg-yellow-400 text-xs text-[#0045B5] opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                    <i class="fas fa-expand"></i>
                                </span>
                            </span>
                        </button>
                    </template>
                </div>

                {{-- Pagination --}}
                <div x-show="totalPages > 1" x-cloak class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 sm:flex-row">
                    <p class="text-sm text-slate-600">
                        Showing <span class="font-semibold text-[#0045B5]" x-text="((page - 1) * perPage) + 1"></span>–<span class="font-semibold text-[#0045B5]" x-text="Math.min(page * perPage, list.length)"></span>
                        of <span class="font-semibold text-[#0045B5]" x-text="list.length"></span> photos
                    </p>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" @click="go(page - 1)" :disabled="page <= 1"
                            :class="page <= 1 ? 'cursor-not-allowed opacity-40' : 'hover:border-[#0045B5] hover:bg-[#0045B5] hover:text-white'"
                            class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-[#0045B5] transition">
                            <i class="fas fa-chevron-left text-xs"></i> Prev
                        </button>
                        <template x-for="n in totalPages" :key="n">
                            <button type="button" @click="go(n)" x-text="n"
                                :class="page === n ? 'border-[#0045B5] bg-[#0045B5] text-white shadow-sm' : 'border-slate-200 bg-white text-[#0045B5] hover:border-[#0045B5]'"
                                class="h-9 min-w-[2.25rem] rounded-lg border px-2.5 text-sm font-semibold transition"></button>
                        </template>
                        <button type="button" @click="go(page + 1)" :disabled="page >= totalPages"
                            :class="page >= totalPages ? 'cursor-not-allowed opacity-40' : 'hover:border-[#0045B5] hover:bg-[#0045B5] hover:text-white'"
                            class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-[#0045B5] transition">
                            Next <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        {{-- Full-size viewer --}}
        <div x-show="open" x-transition.opacity x-cloak style="display: none"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4" @click.self="close()">
            <button type="button" @click="close()" aria-label="Close"
                class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-xl text-white hover:bg-yellow-400 hover:text-[#0045B5]">
                <i class="fas fa-xmark"></i>
            </button>
            <button type="button" @click="prev()" aria-label="Previous photo"
                class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:left-6">
                <i class="fas fa-chevron-left"></i>
            </button>
            <figure class="max-h-full max-w-5xl" x-show="list.length">
                <img :src="list[i]?.src" :alt="list[i]?.caption" class="mx-auto max-h-[80vh] w-auto rounded-lg object-contain shadow-2xl">
                <figcaption class="mt-3 text-center text-sm text-white">
                    <span class="font-semibold" x-text="list[i]?.caption"></span>
                    <span class="ml-2 text-white/60" x-text="(i + 1) + ' / ' + list.length"></span>
                </figcaption>
            </figure>
            <button type="button" @click="next()" aria-label="Next photo"
                class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:right-6">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>
@endsection
