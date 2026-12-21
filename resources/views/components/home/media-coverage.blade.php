{{--
    "Media Coverage" section (homepage right before Gallery Highlights, and /media-coverage).
    Managed dynamically in Admin > Manage Media Coverage (media_coverages table).
    - Homepage ($isPage = false): each clipping sits on a school-blue clipboard with a metal clip.
      Every card opens the /media-coverage page (no popup on the homepage).
    - /media-coverage ($isPage = true): light "press board"; each clipping is shown whole, taped on like
      a paper cutting. Clicking one opens the full-size viewer with prev / next.
    Newspaper names are kept in the database but not shown. Master Poppins font, blue #0045B5 / white / yellow.
--}}
@props(['items' => collect(), 'hasMore' => false, 'isPage' => false, 'stats' => []])

@php
    $rawItems = $items instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($items->items())
        : collect($items);

    $cards = $rawItems->filter(fn ($m) => $m->image && is_file(public_path($m->image)))
        ->values()
        ->map(fn ($m) => [
            'src' => asset($m->image),
            'title' => $m->title,
            'date' => $m->published_date ? $m->published_date->format('d M Y') : null,
            'description' => $m->description,
            'link' => $m->link,
        ]);
    $mediaUrl = route('media-coverage');
    $tilts = ['-rotate-1', 'rotate-1', 'rotate-0', 'rotate-[0.6deg]'];
@endphp

@if (!$isPage)
    {{-- ===================== HOMEPAGE: clipboards ===================== --}}
    <section id="media-coverage" class="relative w-full overflow-hidden bg-[#F5F8FD] py-14 md:py-20">
        {{-- dotted board texture + soft decorations --}}
        <div class="pointer-events-none absolute inset-0 opacity-60"
            style="background-image: radial-gradient(#0045B51a 1px, transparent 1px); background-size: 22px 22px;"></div>
        <i class="fas fa-newspaper pointer-events-none absolute -left-10 top-16 -rotate-12 text-[180px] text-[#0045B5]/[0.04]"></i>
        <i class="fas fa-newspaper pointer-events-none absolute -right-8 bottom-10 rotate-12 text-[220px] text-[#0045B5]/[0.04]"></i>
        <div class="pointer-events-none absolute -top-24 left-1/2 h-72 w-[42rem] -translate-x-1/2 rounded-full bg-yellow-300/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="inline-flex items-center gap-2 rounded-full bg-[#0045B5]/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-[#0045B5]">
                    <i class="fas fa-newspaper text-yellow-500"></i> In The News
                </p>
                <h2 class="mt-3 text-3xl font-bold text-[#0045B5] md:text-4xl">Media Coverage</h2>
                <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
                <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                    Sudarshan Central School in the news: sports meets, cultural programmes, seminars and events, as reported by Patna's newspapers.
                </p>

                @if (!empty($stats['total']))
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <span class="inline-flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-4 text-sm font-semibold text-[#0045B5] shadow-sm ring-1 ring-slate-200">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0045B5] text-xs text-yellow-300"><i class="fas fa-newspaper"></i></span>
                            {{ $stats['total'] }} News {{ \Illuminate\Support\Str::plural('Feature', $stats['total']) }}
                        </span>
                        @if (!empty($stats['since']))
                            <span class="inline-flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-4 text-sm font-semibold text-[#0045B5] shadow-sm ring-1 ring-slate-200">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-400 text-xs text-[#0045B5]"><i class="far fa-calendar-alt"></i></span>
                                In the News Since {{ $stats['since'] }}
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-4 text-sm font-semibold text-[#0045B5] shadow-sm ring-1 ring-slate-200">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0045B5] text-xs text-yellow-300"><i class="fas fa-award"></i></span>
                            Leading Patna Dailies
                        </span>
                    </div>
                @endif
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
                <div class="mt-16 grid grid-cols-1 items-start gap-x-8 gap-y-16 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($cards as $n => $card)
                        {{-- every other clipboard sits a little lower on desktop, like boards hung on a wall --}}
                        <a href="{{ $mediaUrl }}" class="group block min-w-0 focus:outline-none {{ $n % 2 ? 'lg:mt-12' : '' }}">
                            {{-- clipboard --}}
                            <div class="relative rounded-2xl bg-gradient-to-br from-[#2368dc] via-[#0045B5] to-[#00307f] p-3.5 pt-11 shadow-[0_18px_40px_-12px_rgba(0,69,181,0.45)] ring-1 ring-[#002a70]/40 transition duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_28px_55px_-14px_rgba(0,69,181,0.55)] group-focus-visible:ring-4 group-focus-visible:ring-yellow-400">
                                {{-- glossy edge on the board --}}
                                <span class="pointer-events-none absolute inset-0 rounded-2xl bg-gradient-to-b from-white/20 via-transparent to-transparent"></span>
                                <span class="pointer-events-none absolute inset-[3px] rounded-[14px] ring-1 ring-white/10"></span>

                                {{-- metal clip: hinge plate, rivets, hanging hole and lever --}}
                                <span class="absolute -top-5 left-1/2 z-20 h-14 w-36 -translate-x-1/2">
                                    <span class="absolute inset-x-0 top-0 h-11 rounded-t-[22px] rounded-b-lg bg-gradient-to-b from-white via-slate-300 to-slate-400 shadow-[0_6px_10px_-2px_rgba(0,0,0,0.35)] ring-1 ring-slate-500/60"></span>
                                    <span class="absolute left-1/2 top-2 h-4 w-11 -translate-x-1/2 rounded-full bg-[#F5F8FD] shadow-[inset_0_2px_3px_rgba(0,0,0,0.35)]"></span>
                                    <span class="absolute left-3 top-7 h-2.5 w-2.5 rounded-full bg-gradient-to-br from-slate-200 to-slate-500 ring-1 ring-slate-600/50"></span>
                                    <span class="absolute right-3 top-7 h-2.5 w-2.5 rounded-full bg-gradient-to-br from-slate-200 to-slate-500 ring-1 ring-slate-600/50"></span>
                                    <span class="absolute inset-x-2 bottom-1 h-3 rounded-b-md bg-gradient-to-b from-slate-300 to-slate-500 shadow-md"></span>
                                </span>

                                {{-- sheet peeking underneath --}}
                                <span class="absolute inset-x-6 bottom-2.5 top-10 rotate-[2.5deg] rounded-md bg-white/60"></span>

                                {{-- the clipping --}}
                                <div class="relative {{ $n % 2 ? 'rotate-1' : '-rotate-1' }} rounded-md bg-white p-2 shadow-[0_4px_12px_rgba(0,0,0,0.18)] transition duration-500 group-hover:rotate-0">
                                    <div class="relative aspect-[4/5] overflow-hidden rounded-sm bg-slate-100">
                                        <img src="{{ $card['src'] }}" alt="{{ $card['title'] }}" loading="lazy"
                                            class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-105">
                                        {{-- paper fade at the bottom --}}
                                        <span class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white/90 to-transparent"></span>
                                        <span class="absolute inset-0 flex items-center justify-center bg-[#0045B5]/55 opacity-0 backdrop-blur-[1px] transition duration-300 group-hover:opacity-100">
                                            <span class="inline-flex translate-y-2 items-center gap-2 rounded-full bg-yellow-400 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#0045B5] shadow-lg transition duration-300 group-hover:translate-y-0">
                                                <i class="fas fa-book-open"></i> Read Coverage
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                @if ($card['date'])
                                    <span class="absolute -bottom-3.5 left-5 z-10 inline-flex items-center gap-1.5 rounded-full bg-yellow-400 px-3.5 py-1.5 text-[11px] font-bold text-[#0045B5] shadow-md ring-[3px] ring-[#F5F8FD]">
                                        <i class="far fa-calendar-alt"></i>{{ $card['date'] }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-7 border-l-[3px] border-yellow-400 pl-4">
                                <h3 class="font-bold leading-snug text-[#0045B5] line-clamp-2">{{ $card['title'] }}</h3>
                                @if ($card['description'])
                                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600 line-clamp-2">{{ $card['description'] }}</p>
                                @endif
                                <span class="mt-3 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0045B5] transition group-hover:text-yellow-600">
                                    Read More
                                    <i class="fas fa-arrow-right text-[10px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-14 text-center">
                    <a href="{{ $mediaUrl }}"
                        class="group inline-flex items-center gap-3 rounded-full bg-[#0045B5] py-2 pl-7 pr-2 text-sm font-semibold text-white shadow-lg shadow-[#0045B5]/25 transition hover:-translate-y-0.5 hover:bg-[#00307f]">
                        View All Media Coverage
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-yellow-400 text-xs text-[#0045B5] transition group-hover:translate-x-1">
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>
            @endif
        </div>
    </section>
@else
    {{-- ===================== /media-coverage: press board ===================== --}}
    <section id="media-coverage" class="relative w-full overflow-hidden bg-[#F5F8FD] py-14 md:py-20"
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
        @keydown.arrow-left.window="open && prev()">

        {{-- dotted board texture --}}
        <div class="pointer-events-none absolute inset-0 opacity-60"
            style="background-image: radial-gradient(#0045B51a 1px, transparent 1px); background-size: 22px 22px;"></div>

        <div class="relative mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="inline-flex items-center gap-2 rounded-full bg-[#0045B5]/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-[#0045B5]">
                    <i class="fas fa-newspaper text-yellow-500"></i> In The News
                </p>
                <h1 class="mt-3 text-3xl font-bold text-[#0045B5] md:text-4xl">Media Coverage</h1>
                <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
                <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                    Sudarshan Central School in the news: sports meets, cultural programmes, seminars and events, as reported by Patna's newspapers.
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
                <div class="mt-12 columns-1 gap-7 sm:columns-2 lg:columns-3 xl:columns-4">
                    @foreach ($cards as $n => $card)
                        <figure class="mb-8 break-inside-avoid pt-3">
                            <button type="button" @click="show({{ $n }})"
                                class="group relative block w-full {{ $tilts[$n % count($tilts)] }} rounded-xl bg-white p-3 pb-4 text-left shadow-lg shadow-[#0045B5]/10 ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1.5 hover:rotate-0 hover:shadow-2xl hover:shadow-[#0045B5]/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                                {{-- tape strip --}}
                                <span class="absolute -top-3 left-1/2 z-10 h-6 w-24 -translate-x-1/2 -rotate-2 rounded-sm bg-yellow-300/80 shadow-sm"></span>

                                <span class="relative block overflow-hidden rounded-lg bg-slate-100 ring-1 ring-slate-200">
                                    <img src="{{ $card['src'] }}" alt="{{ $card['title'] }}" loading="lazy"
                                        class="block max-h-[520px] w-full object-cover object-top transition duration-700 group-hover:scale-[1.04]">
                                    <span class="absolute inset-0 flex items-center justify-center bg-[#0045B5]/55 opacity-0 transition duration-300 group-hover:opacity-100">
                                        <span class="inline-flex translate-y-2 items-center gap-2 rounded-full bg-yellow-400 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#0045B5] shadow-lg transition duration-300 group-hover:translate-y-0">
                                            <i class="fas fa-magnifying-glass-plus"></i> Read Clipping
                                        </span>
                                    </span>
                                    @if ($card['date'])
                                        <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-[#0045B5] px-3 py-1 text-[11px] font-semibold text-white shadow-md">
                                            <i class="far fa-calendar-alt text-yellow-300"></i>{{ $card['date'] }}
                                        </span>
                                    @endif
                                </span>

                                <span class="mt-4 block px-1">
                                    <span class="font-bold leading-snug text-[#0045B5] line-clamp-2">{{ $card['title'] }}</span>
                                    @if ($card['description'])
                                        <span class="mt-1.5 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $card['description'] }}</span>
                                    @endif
                                </span>
                            </button>

                            @if ($card['link'])
                                <a href="{{ $card['link'] }}" target="_blank" rel="noopener"
                                    class="mt-3 inline-flex items-center gap-1 px-1 text-xs font-semibold text-slate-500 transition hover:text-[#0045B5]">
                                    Original Article <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                                </a>
                            @endif
                        </figure>
                    @endforeach
                </div>

                @if (method_exists($items, 'hasPages') && $items->hasPages())
                    <div class="mt-6">
                        {{ $items->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- Full-size viewer --}}
        <div x-show="open" x-transition.opacity x-cloak style="display: none"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-[#001a4d]/95 p-4 backdrop-blur-sm" @click.self="close()">
            <button type="button" @click="close()" aria-label="Close"
                class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-xl text-white hover:bg-yellow-400 hover:text-[#0045B5]">
                <i class="fas fa-xmark"></i>
            </button>
            <button type="button" @click="prev()" aria-label="Previous clipping" x-show="items.length > 1"
                class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:left-6">
                <i class="fas fa-chevron-left"></i>
            </button>
            <figure class="max-h-full max-w-5xl" x-show="items.length">
                <img :src="items[i]?.src" :alt="items[i]?.title" class="mx-auto max-h-[74vh] w-auto rounded-xl bg-white object-contain p-2 shadow-2xl">
                <figcaption class="mx-auto mt-4 max-w-2xl rounded-2xl bg-white/10 px-5 py-3 text-center text-white ring-1 ring-white/15">
                    <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-xs">
                        <span x-show="items[i]?.date" class="inline-flex items-center gap-1.5 text-yellow-300">
                            <i class="far fa-calendar-alt"></i><span x-text="items[i]?.date"></span>
                        </span>
                        <span class="text-white/60" x-text="(i + 1) + ' / ' + items.length"></span>
                    </div>
                    <p class="mt-1 font-semibold" x-text="items[i]?.title"></p>
                    <p x-show="items[i]?.description" x-text="items[i]?.description" class="mt-1 text-xs leading-relaxed text-white/75"></p>
                    <a x-show="items[i]?.link" :href="items[i]?.link" target="_blank" rel="noopener"
                        class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-yellow-300 hover:bg-yellow-400 hover:text-[#0045B5]">
                        Open Original Article <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </figcaption>
            </figure>
            <button type="button" @click="next()" aria-label="Next clipping" x-show="items.length > 1"
                class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white hover:bg-yellow-400 hover:text-[#0045B5] sm:right-6">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>
@endif
