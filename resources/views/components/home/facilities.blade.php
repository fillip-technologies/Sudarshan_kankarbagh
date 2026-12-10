{{--
    Homepage "Our Facilities" section.
    Each card = the facility's first photo with only its name on it (from resources/data/facilities.php:
    title, icon, "home" photo and optional "home_pos"). Each card links to the facility page.
    A card whose photo file is missing shows a blue icon placeholder until the photo is added.
    Full width, smooth endless scrolling: the cards are printed twice and the strip slides left without
    stopping; when the first set has passed, the second set is in exactly the same place, so the loop
    never jumps back. It stops while the mouse is on a card. Speed: change --facilities-speed below (seconds for one full round).
    Font comes from the master layout.
--}}
@php
    $facilities = include resource_path('data/facilities.php');
    $photo = fn ($p) => $p && file_exists(public_path($p)) ? asset($p) : null;
@endphp

<style>
    @keyframes facilities-marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    .facilities-marquee { --facilities-speed: 60s; animation: facilities-marquee var(--facilities-speed) linear infinite; }
    /* stop while the mouse is on the strip (or a card has keyboard focus), so a card can be clicked */
    .facilities-marquee:hover, .facilities-marquee:focus-within { animation-play-state: paused; }
</style>

<section id="facilities" class="w-full overflow-hidden bg-[#F5F8FD] py-12 sm:py-14 md:py-16">

    {{-- Heading --}}
    <div class="px-4 sm:px-6 lg:px-10">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#0045B5]">Facilities</p>
        <h2 class="mt-3 border-l-4 border-[#0045B5] pl-4 text-3xl font-bold leading-tight text-slate-900 md:text-4xl">
            Our Facilities
        </h2>
    </div>

    {{-- Endless strip (soft fade at both edges) --}}
    <div class="mt-8 [mask-image:linear-gradient(to_right,transparent,black_4%,black_96%,transparent)]">
        <div class="facilities-marquee flex w-max py-3">
            @foreach ([false, true] as $copy)
                @foreach ($facilities as $f)
                    @php $img = $photo($f['home']); @endphp
                    <div class="shrink-0 pr-5" @if ($copy) aria-hidden="true" @endif>
                        <a href="{{ url($f['slug']) }}" @if ($copy) tabindex="-1" @endif
                            class="group relative block aspect-[3/4] w-[240px] overflow-hidden rounded-2xl bg-[#0045B5] shadow-lg shadow-[#0045B5]/15 transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-[#0045B5]/30 sm:w-[270px] lg:w-[290px]">

                            {{-- photo (or blue icon placeholder until the photo is added) --}}
                            @if ($img)
                                <img src="{{ $img }}" alt="{{ $copy ? '' : $f['title'] . ' at Sudarshan Central School' }}" loading="lazy"
                                    @if (!empty($f['home_pos'])) style="object-position: {{ $f['home_pos'] }}" @endif
                                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0045B5] to-[#002a70]">
                                    <i class="fas {{ $f['icon'] }} text-7xl text-white/20"></i>
                                </div>
                            @endif

                            {{-- dark fade for the name; turns blue on hover --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent transition-opacity duration-500 group-hover:opacity-0"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0045B5]/95 via-[#0045B5]/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

                            {{-- name --}}
                            <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5">
                                <div>
                                    <span class="mb-3 block h-1 w-10 rounded-full bg-yellow-400 transition-all duration-500 group-hover:w-16"></span>
                                    <h3 class="text-xl font-bold leading-snug text-white drop-shadow">{{ $f['title'] }}</h3>
                                </div>
                                <span class="flex h-10 w-10 shrink-0 translate-y-2 items-center justify-center rounded-full bg-yellow-400 text-[#0045B5] opacity-0 transition duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                                    <i class="fas fa-arrow-right text-sm"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

</section>
