{{--
    Homepage "Our Mission / Our Vision / Our Educational Philosophy" (after Insights into Our School).
    3 matching cards: school photo on top, icon badge, title, text. Philosophy = 3 dot points.
    Photos: public/facilities/smart-class.jpg, library-1.jpg, painting.jpg.
    School's own text. Master Poppins font, blue #0045B5 / white / yellow.
--}}
@php
    // Text lives in resources/data/mission-vision.php (shared with the /mission-vision page)
    $mv = include resource_path('data/mission-vision.php');
    $cards = collect([$mv['mission'], $mv['vision'], $mv['philosophy']])->map(fn ($c) => [
        'title' => $c['title'],
        'icon' => $c['icon'],
        'photo' => $c['photo'],
        'pos' => $c['pos'],
        'lead' => $c['statement'] ?? null,
        'label' => $c['label'] ?? null,
        'points' => array_column($c['points'] ?? [], 1),
        'text' => $c['text'] ?? null,
    ])->all();
@endphp

<section id="mission-vision" class="w-full bg-[#F5F8FD] py-14 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">

        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">What Guides Us</p>
            <h2 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Mission, Vision &amp; Philosophy</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($cards as $card)
                @php $hi = $loop->iteration === 2; // middle card (Vision) highlighted in blue @endphp
                <article class="group flex flex-col overflow-hidden rounded-xl {{ $hi ? 'bg-[#0045B5] shadow-xl' : 'bg-white shadow-sm ring-1 ring-slate-200' }} transition duration-300 hover:-translate-y-1 hover:shadow-xl {{ $loop->last ? 'md:col-span-2 lg:col-span-1' : '' }}">
                    {{-- Photo --}}
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ asset($card['photo']) }}" alt="{{ $card['title'] }}" loading="lazy"
                            style="object-position: {{ $card['pos'] }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute inset-0 bg-gradient-to-t {{ $hi ? 'from-[#0045B5]' : 'from-[#0045B5]/50' }} to-transparent"></span>
                    </div>

                    {{-- Body --}}
                    <div class="relative flex flex-1 flex-col px-6 pb-7 pt-10">
                        <span class="absolute -top-7 left-6 flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400 text-xl text-[#0045B5] shadow-lg ring-4 {{ $hi ? 'ring-[#0045B5]' : 'ring-white' }}">
                            <i class="fas {{ $card['icon'] }}"></i>
                        </span>

                        <h3 class="text-xl font-bold {{ $hi ? 'text-white' : 'text-[#0045B5]' }}">{{ $card['title'] }}</h3>
                        <span class="mt-2 block h-0.5 w-10 bg-yellow-400 transition-all duration-300 group-hover:w-16"></span>

                        @if ($card['lead'])
                            <p class="mt-4 {{ $hi ? 'border-l-4 border-yellow-400 pl-4 text-lg font-semibold leading-8 text-white' : 'text-[15px] font-medium leading-7 text-slate-800' }}">{{ $card['lead'] }}</p>
                        @endif

                        @if ($card['label'])
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-[#0045B5]">{{ $card['label'] }}</p>
                        @endif

                        @if ($card['points'])
                            <ul class="mt-3 space-y-2.5">
                                @foreach ($card['points'] as $point)
                                    <li class="flex gap-3 text-sm leading-6 text-slate-600">
                                        <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-yellow-400"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($card['text'])
                            <p class="mt-5 text-sm leading-7 {{ $hi ? 'text-blue-100' : 'text-slate-600' }}">{{ $card['text'] }}</p>
                        @endif
                        @if ($hi)
                            <i class="fas fa-quote-right mt-auto self-end pt-6 text-6xl text-white/10"></i>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
