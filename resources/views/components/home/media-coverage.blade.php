{{--
    "Media Coverage" section (homepage right before Gallery Highlights, and /media-coverage).
    Managed dynamically in Admin > Manage Media Coverage (media_coverages table).
    - On the homepage ($isPage = false): clicking a card opens the /media-coverage page (no popup on homepage).
    - On /media-coverage ($isPage = true): clicking a card opens the full-size viewer with prev / next.
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@props(['items' => collect(), 'hasMore' => false, 'isPage' => false])

@php
    $rawItems = $items instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($items->items())
        : collect($items);

    $cards = $rawItems->filter(fn ($m) => $m->image && is_file(public_path($m->image)))
        ->values()
        ->map(fn ($m) => [
            'src' => asset($m->image),
            'title' => $m->title,
            'media_name' => $m->media_name,
            'date' => $m->published_date ? $m->published_date->format('d M Y') : null,
            'description' => $m->description,
            'link' => $m->link,
        ]);
    $mediaUrl = route('media-coverage');
@endphp

<section id="media-coverage" class="w-full bg-[#F5F8FD] py-14 md:py-20"
    @if ($isPage)
        x-data="{
            open: false,
            i: 0,
            items: @js($cards),
            show(n) {
                if (!this.items.length) return;
                this.i = n;
                this.open = true;
                document.body.style.overflow = 'hidden';
            },
            close() {
                this.open = false;
                document.body.style.overflow = '';
            },
            next() {
                if (!this.items.length) return;
                this.i = (this.i + 1) % this.items.length;
            },
            prev() {
                if (!this.items.length) return;
                this.i = (this.i - 1 + this.items.length) % this.items.length;
            }
        }"
        @keydown.escape.window="open && close()"
        @keydown.arrow-right.window="open && next()"
        @keydown.arrow-left.window="open && prev()"
    @endif>

    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
        {{-- Heading --}}
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">In The News</p>
            @if ($isPage)
                <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Media Coverage</h1>
            @else
                <h2 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Media Coverage</h2>
            @endif
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
            <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                Newspaper features, press clippings, and moments of recognition from the media.
            </p>
        </div>

        @if ($cards->isEmpty())
            <div class="mx-auto mt-10 max-w-xl rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#F5F8FD] text-2xl text-[#0045B5]">
                    <i class="fas fa-newspaper"></i>
                </span>
                <p class="mt-4 font-semibold text-[#0045B5]">Media Coverage Updates Coming Soon</p>
                <p class="mt-1 text-sm text-slate-500">Press features and newspaper clippings will appear here once added.</p>
            </div>
        @else
            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($cards as $n => $card)
                    <article class="group flex flex-col overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                        @if ($isPage)
                            <button type="button" @click="show({{ $n }})"
                                class="relative block aspect-[4/3] w-full overflow-hidden bg-slate-100 text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                        @else
                            <a href="{{ $mediaUrl }}"
                                class="relative block aspect-[4/3] w-full overflow-hidden bg-slate-100 text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                        @endif
                                <img src="{{ $card['src'] }}" alt="{{ $card['title'] }}" loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <span class="absolute inset-0 bg-gradient-to-t from-[#0045B5]/70 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></span>

                                @if ($card['media_name'])
                                    <span class="absolute left-3 top-3 rounded-full bg-[#0045B5]/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-yellow-300 shadow">
                                        {{ $card['media_name'] }}
                                    </span>
                                @endif

                                <span class="absolute bottom-3 right-3 flex h-9 w-9 translate-y-2 items-center justify-center rounded-full bg-yellow-400 text-xs text-[#0045B5] opacity-0 shadow transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                    <i class="fas {{ $isPage ? 'fa-expand' : 'fa-arrow-right' }}"></i>
                                </span>
                        @if ($isPage)
                            </button>
                        @else
                            </a>
                        @endif

                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            @if ($card['date'])
                                <p class="text-xs font-medium text-slate-400">
                                    <i class="far fa-calendar-alt mr-1 text-yellow-500"></i>{{ $card['date'] }}
                                </p>
                            @endif

                            <h3 class="mt-1 text-base font-bold leading-snug text-[#0045B5] line-clamp-2">
                                @if ($isPage)
                                    <button type="button" @click="show({{ $n }})" class="text-left hover:underline focus:outline-none">
                                        {{ $card['title'] }}
                                    </button>
                                @else
                                    <a href="{{ $mediaUrl }}" class="hover:underline">
                                        {{ $card['title'] }}
                                    </a>
                                @endif
                            </h3>

                            @if ($card['description'])
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-2">
                                    {{ $card['description'] }}
                                </p>
                            @endif

                            <div class="mt-auto flex items-center justify-between gap-3 pt-4">
                                @if ($isPage)
                                    <button type="button" @click="show({{ $n }})"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#0045B5] transition hover:text-yellow-600">
                                        <i class="fas fa-magnifying-glass-plus"></i> View Clipping
                                    </button>
                                @else
                                    <a href="{{ $mediaUrl }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#0045B5] transition hover:text-yellow-600">
                                        View Media Coverage <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                @endif

                                @if ($card['link'])
                                    <a href="{{ $card['link'] }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 transition hover:text-[#0045B5]">
                                        Article <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if (!$isPage)
                <div class="mt-10 text-center">
                    <a href="{{ $mediaUrl }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#0045B5] px-7 py-3 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                        View All Media Coverage <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            @elseif (method_exists($items, 'hasPages') && $items->hasPages())
                <div class="mt-10">
                    {{ $items->links() }}
                </div>
            @endif
        @endif
    </div>

    @if ($isPage)
        {{-- Full-size viewer (separate /media-coverage page only) --}}
        <div x-show="open" x-transition.opacity x-cloak style="display: none"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4" @click.self="close()">
            <button type="button" @click="close()" aria-label="Close"
                class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-xl text-white hover:bg-yellow-400 hover:text-[#0045B5]">
                <i class="fas fa-xmark"></i>
            </button>
            <button type="button" @click="prev()" aria-label="Previous media item" x-show="items.length > 1"
                class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:left-6">
                <i class="fas fa-chevron-left"></i>
            </button>
            <figure class="max-h-full max-w-5xl" x-show="items.length">
                <img :src="items[i]?.src" :alt="items[i]?.title" class="mx-auto max-h-[78vh] w-auto rounded-lg bg-white object-contain shadow-2xl">
                <figcaption class="mt-3 text-center text-sm text-white">
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <span x-show="items[i]?.media_name" x-text="items[i]?.media_name"
                            class="rounded-full bg-yellow-400 px-2.5 py-0.5 text-xs font-bold uppercase text-[#0045B5]"></span>
                        <span class="font-semibold" x-text="items[i]?.title"></span>
                        <span x-show="items[i]?.date" x-text="'· ' + items[i]?.date" class="text-white/70"></span>
                        <span class="text-white/60" x-text="'(' + (i + 1) + ' / ' + items.length + ')'"></span>
                    </div>
                    <p x-show="items[i]?.description" x-text="items[i]?.description" class="mx-auto mt-1 max-w-2xl text-xs text-white/80"></p>
                    <a x-show="items[i]?.link" :href="items[i]?.link" target="_blank" rel="noopener"
                        class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-yellow-300 hover:bg-yellow-400 hover:text-[#0045B5]">
                        Open Original Article <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </figcaption>
            </figure>
            <button type="button" @click="next()" aria-label="Next media item" x-show="items.length > 1"
                class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:right-6">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    @endif
</section>
