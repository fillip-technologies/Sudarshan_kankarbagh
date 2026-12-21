{{--
    Homepage "Our Facilities" section.
    Each card = the facility's first photo with only its name on it (from resources/data/facilities.php:
    title, icon, "home" photo and optional "home_pos"). Each card links to the facility page.
    A card whose photo file is missing shows a blue icon placeholder until the photo is added.
    Every card shows only the name near the top; the card images (uploaded in the admin) are designed
    with the facility icon above that spot, like "Our Campus".
    Full width, smooth endless scrolling that pauses on hover/focus/interaction, with left/right arrow
    buttons and manual scroll (swipe, trackpad/wheel, or mouse drag) whenever the user wants.
    Font comes from the master layout.
--}}
@php
    $facilities = include resource_path('data/facilities.php');
    $overrides = \App\Models\FacilityHomeImage::all()->keyBy('slug');
    $photo = fn ($p) => $p && file_exists(public_path($p)) ? asset($p) : null;
@endphp

<style>
    .facilities-track {
        scroll-behavior: auto !important;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .facilities-track::-webkit-scrollbar {
        display: none;
    }
</style>

<section id="facilities" class="w-full overflow-hidden bg-[#F5F8FD] py-12 sm:py-14 md:py-16">

    {{-- Heading --}}
    <div class="px-4 sm:px-6 lg:px-10">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#0045B5]">Facilities</p>
        <h2 class="mt-3 border-l-4 border-[#0045B5] pl-4 text-3xl font-bold leading-tight text-slate-900 md:text-4xl">
            Our Facilities
        </h2>
    </div>

    {{-- Interactive endless strip with left/right controls --}}
    <div data-facilities-carousel class="relative mt-8">

        {{-- Left scroll icon --}}
        <button type="button" data-facilities-prev aria-label="Scroll facilities left"
            class="absolute left-2 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-[#0045B5] shadow-lg ring-1 ring-[#0045B5]/15 backdrop-blur-sm transition duration-200 hover:scale-105 hover:bg-yellow-400 hover:text-[#0045B5] active:scale-95 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400 sm:left-4 sm:h-11 sm:w-11 lg:left-6">
            <i class="fas fa-chevron-left text-sm sm:text-base"></i>
        </button>

        {{-- Scrollable track (soft fade at both edges) --}}
        <div class="[mask-image:linear-gradient(to_right,transparent,black_4%,black_96%,transparent)]">
            <div data-facilities-track tabindex="0" aria-label="Our Facilities cards"
                class="facilities-track flex overflow-x-auto py-4 cursor-grab active:cursor-grabbing select-none focus:outline-none">
                @foreach ([false, true] as $copy)
                    @foreach ($facilities as $f)
                        @php
                            $override = $overrides->get($f['slug']);
                            $customImg = $override ? $photo($override->home_image) : null;
                            $img = $customImg ?? $photo($f['home']);
                            $pos = $customImg ? ($override->home_pos ?: null) : ($f['home_pos'] ?? null);
                        @endphp
                        <div data-facility-card class="shrink-0 pr-5" @if ($copy) aria-hidden="true" @endif>
                            <a href="{{ url($f['slug']) }}" draggable="false" @if ($copy) tabindex="-1" @endif
                                class="group relative block aspect-[3/4] w-[240px] overflow-hidden rounded-2xl bg-[#0045B5] shadow-lg shadow-[#0045B5]/15 transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-[#0045B5]/30 sm:w-[270px] lg:w-[290px]">

                                {{-- photo (or blue icon placeholder until the photo is added) --}}
                                @if ($img)
                                    <img src="{{ $img }}" alt="{{ $copy ? '' : $f['title'] . ' at Sudarshan Central School' }}" loading="lazy" draggable="false"
                                        @if ($pos) style="object-position: {{ $pos }}" @endif
                                        class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out origin-top group-hover:scale-105">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0045B5] to-[#002a70]">
                                        <i class="fas {{ $f['icon'] }} text-7xl text-white/20"></i>
                                    </div>
                                @endif

                                {{-- turns blue from the bottom on hover --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0045B5]/90 via-[#0045B5]/20 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

                                {{-- name, right under the icon --}}
                                <div class="absolute inset-x-0 top-[17%] px-4 text-center">
                                    <h3 class="text-xl font-bold leading-snug text-white [text-shadow:0_2px_8px_rgba(0,0,0,0.35)] sm:text-2xl">{{ $f['title'] }}</h3>
                                    <span class="mx-auto mt-2.5 block h-1 w-10 rounded-full bg-yellow-400 transition-all duration-500 group-hover:w-16"></span>
                                </div>

                                <div class="absolute inset-x-0 bottom-0 flex items-end justify-end gap-3 p-5">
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

        {{-- Right scroll icon --}}
        <button type="button" data-facilities-next aria-label="Scroll facilities right"
            class="absolute right-2 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-[#0045B5] shadow-lg ring-1 ring-[#0045B5]/15 backdrop-blur-sm transition duration-200 hover:scale-105 hover:bg-yellow-400 hover:text-[#0045B5] active:scale-95 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400 sm:right-4 sm:h-11 sm:w-11 lg:right-6">
            <i class="fas fa-chevron-right text-sm sm:text-base"></i>
        </button>

    </div>

</section>

<script>
    (function () {
        const section = document.getElementById('facilities');
        if (!section) return;

        const carousel = section.querySelector('[data-facilities-carousel]');
        const track = section.querySelector('[data-facilities-track]');
        const prevBtn = section.querySelector('[data-facilities-prev]');
        const nextBtn = section.querySelector('[data-facilities-next]');
        if (!carousel || !track || !prevBtn || !nextBtn) return;

        const autoSpeed = 60; // px per second

        let isHovered = false;
        let isFocused = false;
        let isPointerDown = false;
        let dragged = false;
        let startX = 0;
        let startScroll = 0;
        let pauseUntil = 0;
        let pos = track.scrollLeft || 0;
        let lastTime = performance.now();
        let scrollSettleTimer = null;

        // Smooth button-scroll animation state
        let btnAnim = null;

        function getHalf() {
            return track.scrollWidth / 2;
        }

        function getStep() {
            const card = track.querySelector('[data-facility-card]');
            return card ? card.getBoundingClientRect().width : 300;
        }

        function normalizePosition() {
            const half = getHalf();
            if (half <= 0) return;
            if (track.scrollLeft >= half) {
                track.scrollLeft -= half;
                pos = track.scrollLeft;
            }
        }

        function cancelButtonAnim() {
            btnAnim = null;
        }

        function scrollByStep(dir) {
            const half = getHalf();
            if (half <= 0) return;

            const step = getStep();
            const now = performance.now();
            pauseUntil = now + 1800;

            let from = track.scrollLeft;
            let to = (btnAnim ? btnAnim.to : from) + dir * step;

            while (to < 0) {
                track.scrollLeft += half;
                from = track.scrollLeft;
                to += half;
            }
            while (from >= half && to >= half) {
                track.scrollLeft -= half;
                from = track.scrollLeft;
                to -= half;
            }

            pos = from;
            btnAnim = { from, to, start: now, duration: 320 };
        }

        prevBtn.addEventListener('click', (e) => {
            if (e.detail > 0) prevBtn.blur();
            scrollByStep(-1);
        });
        nextBtn.addEventListener('click', (e) => {
            if (e.detail > 0) nextBtn.blur();
            scrollByStep(1);
        });

        // Keyboard arrow navigation when focused inside the strip
        track.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                scrollByStep(-1);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                scrollByStep(1);
            }
        });

        // Pause auto-scroll on mouse hover or keyboard focus-visible
        carousel.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'mouse') isHovered = true;
        });
        carousel.addEventListener('pointerleave', () => {
            isHovered = false;
        });
        carousel.addEventListener('focusin', (e) => {
            if (e.target && e.target.matches && e.target.matches(':focus-visible')) {
                isFocused = true;
            }
        });
        carousel.addEventListener('focusout', (e) => {
            if (!e.relatedTarget || !carousel.contains(e.relatedTarget)) {
                isFocused = false;
            }
        });

        // Mouse click-and-drag scrolling
        track.addEventListener('pointerdown', (e) => {
            if (e.pointerType !== 'mouse' || e.button !== 0) return;
            isPointerDown = true;
            dragged = false;
            startX = e.clientX;
            startScroll = track.scrollLeft;
        });

        window.addEventListener('pointermove', (e) => {
            if (!isPointerDown) return;
            const dx = e.clientX - startX;
            if (!dragged && Math.abs(dx) > 6) {
                dragged = true;
                cancelButtonAnim();
            }
            if (!dragged) return;

            const half = getHalf();
            let nextLeft = startScroll - dx;
            if (half > 0) {
                while (nextLeft < 0) {
                    startScroll += half;
                    nextLeft += half;
                }
                while (nextLeft >= half) {
                    startScroll -= half;
                    nextLeft -= half;
                }
            }
            track.scrollLeft = nextLeft;
            pos = track.scrollLeft;
            pauseUntil = performance.now() + 1800;
        });

        function endMouseDrag() {
            if (!isPointerDown) return;
            isPointerDown = false;
            if (dragged) {
                pos = track.scrollLeft;
                pauseUntil = performance.now() + 1800;
                setTimeout(() => { dragged = false; }, 0);
            }
        }

        window.addEventListener('pointerup', endMouseDrag);
        window.addEventListener('pointercancel', endMouseDrag);

        // Prevent card navigation when the user actually dragged
        track.addEventListener('click', (e) => {
            if (dragged) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);

        // Touch & horizontal wheel awareness
        track.addEventListener('touchstart', () => {
            cancelButtonAnim();
            pauseUntil = performance.now() + 3000;
        }, { passive: true });

        track.addEventListener('touchmove', () => {
            pauseUntil = performance.now() + 3000;
        }, { passive: true });

        track.addEventListener('wheel', (e) => {
            if (Math.abs(e.deltaX) > 0 || e.shiftKey) {
                cancelButtonAnim();
                pauseUntil = performance.now() + 2500;
            }
        }, { passive: true });

        // Sync pos and normalize seamless loop on user scroll (ignore auto-scroll subpixel writes)
        track.addEventListener('scroll', () => {
            if (btnAnim || isPointerDown) return;
            if (Math.abs(track.scrollLeft - pos) > 5) {
                pos = track.scrollLeft;
                pauseUntil = performance.now() + 2000;
                clearTimeout(scrollSettleTimer);
                scrollSettleTimer = setTimeout(() => {
                    normalizePosition();
                    pos = track.scrollLeft;
                }, 150);
            }
        }, { passive: true });

        function tick(now) {
            const dt = Math.min(now - lastTime, 50) / 1000;
            lastTime = now;

            if (btnAnim) {
                const t = Math.min(1, (now - btnAnim.start) / btnAnim.duration);
                const eased = 1 - Math.pow(1 - t, 3);
                track.scrollLeft = btnAnim.from + (btnAnim.to - btnAnim.from) * eased;
                pos = track.scrollLeft;
                if (t >= 1) {
                    btnAnim = null;
                    normalizePosition();
                    pos = track.scrollLeft;
                }
            } else if (!isHovered && !isFocused && !isPointerDown && now >= pauseUntil) {
                const half = getHalf();
                if (half > track.clientWidth) {
                    pos += autoSpeed * dt;
                    if (pos >= half) {
                        pos -= half;
                    }
                    track.scrollLeft = pos;
                }
            }

            requestAnimationFrame(tick);
        }

        requestAnimationFrame(tick);
    })();
</script>
