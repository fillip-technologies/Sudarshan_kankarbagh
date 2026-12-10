{{--
    One facility page (used by every page in resources/views/pages/facilities).
    Content and photos come from resources/data/facilities.php, looked up by slug.
    Top: full-width "page" photo with only the facility name on it (tagline is the first heading below).
    Below: the content blocks, with a sidebar listing all facilities.
    Font comes from the master layout.
--}}
@props(['slug'])

@php
    $facilities = include resource_path('data/facilities.php');
    $f = collect($facilities)->firstWhere('slug', $slug);
    $photo = fn ($p) => $p && file_exists(public_path($p)) ? asset($p) : null;
    $img = $photo($f['page']) ?? $photo($f['home']);
@endphp

{{-- Hero: full-width photo with only the facility name --}}
<section class="relative h-[300px] w-full overflow-hidden bg-[#0045B5] sm:h-[380px] md:h-[460px]">
    @if ($img)
        {{-- blurred copy fills the banner, the whole photo is shown on top (works for tall and wide photos) --}}
        <img src="{{ $img }}" alt="" aria-hidden="true"
            class="absolute inset-0 h-full w-full scale-110 object-cover blur-xl brightness-[0.55]">
        <img src="{{ $img }}" alt="{{ $f['title'] }} at Sudarshan Central School"
            class="relative mx-auto h-full w-auto max-w-full object-contain shadow-2xl shadow-black/40">
    @else
        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0045B5] to-[#003080]">
            <i class="fas {{ $f['icon'] }} text-8xl text-white/20"></i>
        </div>
    @endif
    {{-- dark fade at the bottom so the name is readable --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

    <div class="absolute inset-x-0 bottom-0">
        <div class="mx-auto max-w-6xl px-4 pb-8 sm:px-6 md:pb-10">
            <h1 class="border-l-4 border-yellow-400 pl-4 text-3xl font-bold leading-tight text-white drop-shadow md:text-5xl">
                {{ $f['title'] }}
            </h1>
        </div>
    </div>
    <span class="absolute inset-x-0 bottom-0 h-1.5 bg-yellow-400"></span>
</section>

{{-- Content + sidebar --}}
<section class="w-full bg-white py-12 md:py-16">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_17rem] lg:gap-12">

        <article class="min-w-0 space-y-6">
            {{-- tagline (moved here from the hero) --}}
            <h2 class="text-2xl font-bold leading-snug text-[#0045B5] md:text-3xl">{{ $f['tagline'] }}</h2>
            @foreach ($f['blocks'] as $b)
                @switch($b[0])
                    @case('lead')
                        <p class="text-lg leading-relaxed text-slate-800">{{ $b[1] }}</p>
                        @break

                    @case('p')
                        <p class="text-base leading-relaxed text-slate-600">{{ $b[1] }}</p>
                        @break

                    @case('h')
                        <h2 class="!mt-10 flex items-center gap-3 text-xl font-semibold text-slate-900 md:text-2xl">
                            <span class="h-6 w-1.5 shrink-0 rounded-full bg-[#0045B5]"></span>{{ $b[1] }}
                        </h2>
                        @break

                    @case('cards')
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($b[1] as $c)
                                <div class="rounded-xl border border-slate-200 border-t-4 border-t-[#0045B5] bg-[#F5F8FD] p-5 transition hover:shadow-md">
                                    <h3 class="font-semibold text-[#0045B5]">{{ $c[0] }}</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $c[1] }}</p>
                                </div>
                            @endforeach
                        </div>
                        @break

                    @case('list')
                        <ul class="space-y-3">
                            @foreach ($b[1] as $li)
                                <li class="flex gap-3 text-slate-700">
                                    <i class="fas fa-circle-check mt-1 text-[#0045B5]"></i><span>{{ $li }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @break

                    @case('chips')
                        <div class="flex flex-wrap gap-2">
                            @foreach ($b[1] as $chip)
                                <span class="rounded-full bg-[#0045B5]/10 px-4 py-1.5 text-sm font-medium text-[#0045B5]">{{ $chip }}</span>
                            @endforeach
                        </div>
                        @break

                    @case('quote')
                        <blockquote class="border-l-4 border-yellow-400 bg-[#0045B5] px-6 py-5 text-base font-medium leading-relaxed text-white md:text-lg">
                            {{ $b[1] }}
                        </blockquote>
                        @break

                    @case('split')
                        <div class="grid items-stretch gap-4 sm:grid-cols-2">
                            <div class="flex flex-col justify-center rounded-xl border border-slate-200 border-t-4 border-t-[#0045B5] bg-[#F5F8FD] p-5">
                                <h3 class="font-semibold text-[#0045B5]">{{ $b[1] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $b[2] }}</p>
                            </div>
                            @if ($src = $photo($b[3]))
                                <img src="{{ $src }}" alt="{{ $b[1] }}" loading="lazy" class="aspect-[4/3] h-full w-full rounded-xl object-cover">
                            @endif
                        </div>
                        @break

                    @case('image')
                        @if ($src = $photo($b[1]))
                            <figure class="overflow-hidden rounded-xl sm:max-w-sm">
                                <img src="{{ $src }}" alt="{{ $b[2] ?? $f['title'] }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                            </figure>
                        @endif
                        @break
                @endswitch
            @endforeach
        </article>

        {{-- Sidebar --}}
        <aside class="lg:sticky lg:top-6 lg:self-start">
            <x-layout.sidebar :active="$slug" />
        </aside>

    </div>
</section>
