{{--
    /mission-vision page: Our Mission, Our Vision, Our Educational Philosophy.
    Text: resources/data/mission-vision.php (same text as the homepage section).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@php
    $mv = include resource_path('data/mission-vision.php');
    [$mission, $vision, $philosophy] = [$mv['mission'], $mv['vision'], $mv['philosophy']];
@endphp

{{-- Intro + quick jump cards --}}
<section class="w-full bg-white py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">What Guides Us</p>
            <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Mission, Vision &amp; Philosophy</h1>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
            <p class="mx-auto mt-4 max-w-3xl text-slate-600">
                Everything we do at Sudarshan Central School begins with a simple belief: every child deserves the
                opportunity to learn, and every lesson should help a child grow.
            </p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-3">
            @foreach ([[$mission, '#our-mission'], [$vision, '#our-vision'], [$philosophy, '#our-philosophy']] as [$c, $href])
                <a href="{{ $href }}"
                    class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-[#F5F8FD] p-4 transition hover:-translate-y-1 hover:border-[#0045B5] hover:shadow-lg">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0045B5] text-lg text-yellow-400 transition group-hover:bg-yellow-400 group-hover:text-[#0045B5]">
                        <i class="fas {{ $c['icon'] }}"></i>
                    </span>
                    <span class="font-semibold text-[#0045B5]">{{ $c['title'] }}</span>
                    <i class="fas fa-arrow-down ml-auto text-sm text-slate-400 group-hover:text-[#0045B5]"></i>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Our Mission: photo left, text right --}}
<section id="our-mission" class="w-full scroll-mt-28 bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:px-10">
        <div class="relative">
            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl shadow-xl">
                <img src="{{ asset($mission['photo']) }}" alt="Smart class at Sudarshan Central School" loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover" style="object-position: {{ $mission['pos'] }}">
            </div>
            <span class="absolute -bottom-5 -right-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-yellow-400 text-2xl text-[#0045B5] shadow-lg sm:-right-5">
                <i class="fas {{ $mission['icon'] }}"></i>
            </span>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">Why We Teach</p>
            <h2 class="mt-1 text-2xl font-bold text-[#0045B5] md:text-3xl">{{ $mission['title'] }}</h2>
            <p class="mt-4 border-l-4 border-yellow-400 pl-4 text-lg font-medium leading-relaxed text-slate-800">
                {{ $mission['statement'] }}
            </p>
            <p class="mt-5 font-semibold text-[#0045B5]">{{ $mission['label'] }}</p>
            <ul class="mt-3 space-y-3">
                @foreach ($mission['points'] as [$icon, $point])
                    <li class="flex items-start gap-3 rounded-lg bg-white p-3 shadow-sm">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0045B5]/10 text-sm text-[#0045B5]">
                            <i class="fas {{ $icon }}"></i>
                        </span>
                        <span class="pt-1 text-slate-700">{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- Our Vision: blue band, text left, photo right --}}
<section id="our-vision" class="w-full scroll-mt-28 bg-[#0045B5] py-12 text-white md:py-16">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:px-10">
        <div class="order-2 lg:order-1">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-400">Where We Are Heading</p>
            <h2 class="mt-1 text-2xl font-bold md:text-3xl">{{ $vision['title'] }}</h2>
            <blockquote class="mt-5 rounded-2xl bg-white/10 p-6 ring-1 ring-white/15">
                <i class="fas fa-quote-left text-2xl text-yellow-400"></i>
                <p class="mt-3 text-xl font-semibold leading-relaxed md:text-2xl">{{ $vision['statement'] }}</p>
            </blockquote>
            <p class="mt-5 leading-relaxed text-white/85">{{ $vision['text'] }}</p>
        </div>
        <div class="relative order-1 lg:order-2">
            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl shadow-2xl ring-4 ring-white/15">
                <img src="{{ asset($vision['photo']) }}" alt="Students reading in the library" loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover" style="object-position: {{ $vision['pos'] }}">
            </div>
            <span class="absolute -bottom-5 -left-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-yellow-400 text-2xl text-[#0045B5] shadow-lg sm:-left-5">
                <i class="fas {{ $vision['icon'] }}"></i>
            </span>
        </div>
    </div>
</section>

{{-- Our Educational Philosophy: photo + 3 cards --}}
<section id="our-philosophy" class="w-full scroll-mt-28 bg-white py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">How We Teach</p>
            <h2 class="mt-1 text-2xl font-bold text-[#0045B5] md:text-3xl">{{ $philosophy['title'] }}</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        <div class="mt-10 grid items-stretch gap-6 lg:grid-cols-5">
            <div class="relative min-h-[260px] overflow-hidden rounded-2xl shadow-xl lg:col-span-2">
                <img src="{{ asset($philosophy['photo']) }}" alt="Students at an art and craft activity" loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover" style="object-position: {{ $philosophy['pos'] }}">
                <span class="absolute inset-0 bg-gradient-to-t from-[#0045B5]/80 via-transparent to-transparent"></span>
                <p class="absolute inset-x-0 bottom-0 p-5 text-lg font-semibold text-white">
                    Every child deserves the opportunity to learn.
                </p>
            </div>
            <div class="grid gap-4 lg:col-span-3">
                @foreach ($philosophy['points'] as [$icon, $point])
                    <div class="flex items-start gap-4 rounded-xl border border-slate-200 bg-[#F5F8FD] p-5 transition hover:border-[#0045B5] hover:shadow-md">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#0045B5] text-yellow-400">
                            <i class="fas {{ $icon }}"></i>
                        </span>
                        <p class="pt-1 leading-relaxed text-slate-700">{{ $point }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
