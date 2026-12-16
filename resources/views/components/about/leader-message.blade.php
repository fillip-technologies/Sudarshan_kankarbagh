{{--
    Full leadership message page body (/founder-message, /manager-message, /principal-message).
    @props key = 'founder' | 'manager' | 'principal' (content in resources/data/leaders.php).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@props(['key', 'showOthers' => true])

@php
    $all = include resource_path('data/leaders.php');
    $leader = $all[$key];
    $others = array_filter($all, fn ($k) => $k !== $key, ARRAY_FILTER_USE_KEY);
@endphp

<section class="w-full bg-white py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[20rem_1fr] lg:gap-14">

        {{-- Photo + name (sticky on desktop) --}}
        <aside class="lg:sticky lg:top-6 lg:self-start">
            <div class="relative mx-auto max-w-xs lg:max-w-none">
                <span class="absolute -bottom-3 -right-3 h-full w-full bg-[#0045B5]"></span>
                <span class="absolute -left-3 -top-3 h-20 w-20 bg-yellow-400"></span>
                <img src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}"
                    style="object-position: {{ $leader['focus'] }}"
                    class="relative aspect-[4/5] w-full object-cover shadow-lg">
            </div>
            <div class="mt-8 text-center lg:text-left">
                <h2 class="text-2xl font-bold text-[#0045B5]">{{ $leader['name'] }}</h2>
                <p class="mt-1 text-sm font-medium text-slate-500">{{ $leader['role'] }}</p>
            </div>
            @if ($leader['intro'])
                <p class="mt-4 rounded-lg bg-[#F5F8FD] p-4 text-sm leading-6 text-slate-600 ring-1 ring-slate-200">{{ $leader['intro'] }}</p>
            @endif
        </aside>

        {{-- Message --}}
        <article class="min-w-0">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">{{ $leader['label'] }}</p>
            <h1 class="mt-2 border-l-4 border-yellow-400 pl-4 text-3xl font-bold leading-tight text-[#0045B5] md:text-4xl">
                {{ $leader['heading'] ?? $leader['label'] }}
            </h1>

            <div class="relative mt-8 space-y-5 text-base leading-8 text-slate-700 md:text-[17px] md:text-justify">
                @if ($leader['greeting'])
                    <p class="font-semibold text-[#0045B5]">{{ $leader['greeting'] }}</p>
                @endif
                @foreach ($leader['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if ($leader['quote'])
                <blockquote class="mt-8 border-l-4 border-yellow-400 bg-[#0045B5] px-6 py-5 text-white">
                    <i class="fas fa-quote-left text-2xl text-yellow-300"></i>
                    <p class="mt-2 text-lg font-medium leading-8">{{ $leader['quote'] }}</p>
                </blockquote>
            @endif

            @if ($leader['closing'])
                <p class="mt-8 text-base leading-8 text-slate-700 md:text-[17px]">{{ $leader['closing'] }}</p>
            @endif

            <div class="mt-8 flex items-center gap-4">
                <span class="h-0.5 w-14 rounded-full bg-yellow-400"></span>
                <div class="text-sm leading-6">
                    @if ($leader['signoff'][0])<p class="text-slate-500">{{ $leader['signoff'][0] }}</p>@endif
                    @foreach (array_slice($leader['signoff'], 1) as $i => $line)
                        <p class="{{ $i === 0 ? 'text-lg font-bold text-[#0045B5]' : 'font-medium uppercase tracking-wider text-slate-500' }}">{{ $line }}</p>
                    @endforeach
                </div>
            </div>

            {{-- Link to the other message --}}
            @if ($showOthers)
                @foreach ($others as $other)
                    <a href="{{ url($other['slug']) }}"
                        class="group {{ $loop->first ? 'mt-12' : 'mt-3' }} flex items-center gap-4 rounded-xl bg-[#F5F8FD] p-4 ring-1 ring-slate-200 transition hover:bg-[#0045B5]">
                        <img src="{{ asset($other['photo']) }}" alt="{{ $other['name'] }}" style="object-position: {{ $other['focus'] }}"
                            class="h-16 w-16 shrink-0 rounded-full object-cover ring-2 ring-yellow-400">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold uppercase tracking-wider text-yellow-500">Also read</p>
                            <p class="font-semibold text-[#0045B5] group-hover:text-white">{{ $other['label'] }}</p>
                            <p class="text-sm text-slate-500 group-hover:text-blue-100">{{ $other['name'] }}</p>
                        </div>
                        <i class="fas fa-arrow-right text-[#0045B5] group-hover:text-yellow-300"></i>
                    </a>
                @endforeach
            @endif
        </article>
    </div>
</section>
