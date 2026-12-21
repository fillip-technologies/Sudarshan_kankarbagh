{{--
    Homepage "Awards & Recognition" section (after Mission, Vision & Philosophy).
    Layout follows the 2-column split band UI: heading + two paragraphs on the left,
    sliding photos on the right, over the brand blue #0045B5 background.
    Photos: public/home/award.jpg first, then public/home/awards/ (taken from public/Global.pdf). Add or remove a line below to change them.
--}}
@php
    $awardSlides = [
        ['src' => 'home/award.jpg', 'pos' => '50% 18%', 'alt' => 'Award and recognition received by Sudarshan Central School'],
        ['src' => 'home/awards/award-1-rashtrapati-bhavan.jpg', 'pos' => '50% 30%', 'alt' => 'Dr. Kumar Arunoday with President Pratibha Devi Singh Patil at Rashtrapati Bhavan'],
        ['src' => 'home/awards/award-2-parliament-book-launch.jpg', 'pos' => '50% 30%', 'alt' => 'Book launch at Parliament House with Lok Sabha Speaker Meira Kumar'],
        ['src' => 'home/awards/award-3-deputy-cm.jpg', 'pos' => '50% 40%', 'alt' => 'Recognition from the Deputy Chief Minister of Bihar'],
        ['src' => 'home/awards/award-4-maarniti-award.jpg', 'pos' => '50% 35%', 'alt' => 'Award received at the Maarniti Foundation ceremony'],
        ['src' => 'home/awards/award-5-hindi-sahitya-sammelan.jpg', 'pos' => '50% 50%', 'alt' => 'Honoured at Bihar Hindi Sahitya Sammelan Anandotsav-2025'],
        ['src' => 'home/awards/award-6-lions-club.jpg', 'pos' => '50% 40%', 'alt' => 'Award from Lions Club Pataliputra Astha'],
    ];
@endphp
<section id="awards" class="w-full bg-[#0045B5]">
    <div class="mx-auto max-w-screen-xl items-center gap-12 px-4 py-12 sm:px-6 lg:grid lg:grid-cols-2 lg:gap-16 lg:py-16">
        <div class="text-white/85">
            <h2 class="mb-6 text-3xl font-normal tracking-tight text-white md:text-4xl lg:text-5xl lg:leading-tight">
                Awards &amp; Recognition
            </h2>
            <p class="mb-4 text-base leading-relaxed">
                Since 2002, Sudarshan Central School has been recognized for its dedication to quality, value-based
                education and for nurturing young minds with strong academics, discipline, and moral values.
            </p>
            <p class="text-base leading-relaxed">
                Guided by the ideals of Acharya Shri Sudarshan Ji Maharaj, we continue to blend modern teaching
                practices with holistic development—building confidence, character, and excellence in every student.
            </p>
        </div>

        {{-- same frame as before; the photos slide automatically (pause on hover, swipe on phones) --}}
        <div class="mt-8 lg:mt-0"
            x-data="{
                i: 0,
                n: {{ count($awardSlides) }},
                timer: null,
                touchX: null,
                go(k) { this.i = (k + this.n) % this.n; },
                start() { this.stop(); this.timer = setInterval(() => this.go(this.i + 1), 4000); },
                stop() { clearInterval(this.timer); }
            }"
            x-init="start()"
            @mouseenter="stop()" @mouseleave="start()"
            @touchstart.passive="touchX = $event.touches[0].clientX; stop()"
            @touchend="if (touchX !== null) { const dx = $event.changedTouches[0].clientX - touchX; if (Math.abs(dx) > 40) go(i + (dx < 0 ? 1 : -1)); } touchX = null; start()">
            <div class="relative aspect-[4/3] w-full overflow-hidden shadow-xl">
                <div class="flex h-full transition-transform duration-700 ease-in-out" :style="`transform: translateX(-${i * 100}%)`">
                    @foreach ($awardSlides as $k => $slide)
                        <img src="{{ asset($slide['src']) }}" alt="{{ $slide['alt'] }}" @if ($k) loading="lazy" @endif
                            class="h-full w-full shrink-0 object-cover" style="object-position: {{ $slide['pos'] }}">
                    @endforeach
                </div>

                {{-- left / right arrows --}}
                <button type="button" @click="go(i - 1); start()" aria-label="Previous photo"
                    class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#0045B5] shadow-lg transition duration-200 hover:scale-105 hover:bg-yellow-400 active:scale-95 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                    <i class="fas fa-chevron-left text-sm"></i>
                </button>
                <button type="button" @click="go(i + 1); start()" aria-label="Next photo"
                    class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#0045B5] shadow-lg transition duration-200 hover:scale-105 hover:bg-yellow-400 active:scale-95 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                    <i class="fas fa-chevron-right text-sm"></i>
                </button>

                {{-- dots --}}
                <div class="absolute inset-x-0 bottom-3 flex justify-center gap-2">
                    @foreach ($awardSlides as $k => $slide)
                        <button type="button" @click="go({{ $k }})" aria-label="Show photo {{ $k + 1 }}"
                            class="h-2 rounded-full shadow transition-all duration-300"
                            :class="i === {{ $k }} ? 'w-6 bg-yellow-400' : 'w-2 bg-white/80 hover:bg-white'"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
