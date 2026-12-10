{{--
    "Notices" + "About" section (homepage, after the Founders section).
    Layout taken from the user's reference (two columns with a round icon between them, headings with a
    two-colour underline, slanted "About More" button); colours and font are the site's own
    (blue #0045B5, yellow, master Poppins font).
    Left:  "Notices": each opens its full page /notices/{id}; "View All" opens /notices; they scroll upwards on their own (3 or more notices), stop on hover. Data: ($vnews = vertical notices from Admin > Notice: notice, link, created_at).
           The 5 notices in the database now are DEMO notices: delete them in Admin > Notice.
    Right: About text: the school's own text (start of "About Us"), the full text is on /about-school.
--}}
@props(['notices' => collect()])

@php $notices = $notices->sortByDesc('id')->values(); // newest added first @endphp

<style>
    .two-tone-line { height: 4px; background: linear-gradient(to right, #facc15 0 40%, #0045B5 40% 100%); clip-path: polygon(0 0, 100% 0, calc(100% - 6px) 100%, 0 100%); }
    /* notices move upwards without stopping; printed twice so the loop never jumps; stops on hover */
    @keyframes notice-up { from { transform: translateY(0); } to { transform: translateY(-50%); } }
    .notice-marquee { animation: notice-up var(--notice-speed, 25s) linear infinite; }
    .notice-window:hover .notice-marquee, .notice-marquee:focus-within { animation-play-state: paused; }
    .slant-btn { clip-path: polygon(0 0, 100% 0, calc(100% - 14px) 100%, 0 100%); }
</style>

<section id="notice-board" class="w-full bg-white py-12 sm:py-14 md:py-16">
    <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_auto_1.35fr] lg:gap-10">

        {{-- LEFT: Notices (scroll upwards on their own, stop on hover) --}}
        <div class="min-w-0">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-[#0045B5] md:text-4xl">Notices</h2>
                    <span class="two-tone-line mt-3 block w-56 max-w-full"></span>
                </div>
                <a href="{{ url('notices') }}" class="mb-1 inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-[#0045B5] hover:text-yellow-500">
                    View All <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            @if ($notices->count())
                @php $scroll = $notices->count() >= 3; @endphp
                <div class="notice-window mt-6 h-[22rem] overflow-hidden [mask-image:linear-gradient(to_bottom,transparent,black_6%,black_94%,transparent)]">
                    <ul class="{{ $scroll ? 'notice-marquee' : '' }}" style="--notice-speed: {{ max(12, $notices->count() * 5) }}s">
                        @foreach ($scroll ? [false, true] : [false] as $copy)
                            @foreach ($notices as $notice)
                                @php
                                    $date = $notice->created_at ? \Illuminate\Support\Carbon::parse($notice->created_at) : null;
                                    $isNew = $date && $date->gt(now()->subDays(7));
                                @endphp
                                <li class="pb-3" @if ($copy) aria-hidden="true" @endif>
                                    <a href="{{ url('notices/' . $notice->id) }}" @if ($copy) tabindex="-1" @endif
                                        class="group flex items-start gap-4 rounded-lg border border-slate-100 bg-[#F5F8FD] p-3 transition hover:border-[#0045B5]/30 hover:bg-white hover:shadow-md">

                                        {{-- date box (bell when the notice has no date) --}}
                                        <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-md bg-[#0045B5] text-white">
                                            @if ($date)
                                                <span class="text-lg font-bold leading-none">{{ $date->format('d') }}</span>
                                                <span class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-yellow-300">{{ $date->format('M') }}</span>
                                            @else
                                                <i class="fas fa-bell"></i>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1 text-sm leading-relaxed text-slate-700">
                                            @if ($isNew)
                                                <span class="mr-1 inline-block rounded bg-yellow-400 px-1.5 py-0.5 align-middle text-[10px] font-bold uppercase text-[#0045B5]">New</span>
                                            @endif
                                            <span class="line-clamp-3">{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))), 140) }}</span>
                                        </div>

                                        <i class="fas fa-arrow-right mt-1 text-xs text-[#0045B5]/40 transition group-hover:translate-x-1 group-hover:text-[#0045B5]"></i>
                                    </a>
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="mt-16 text-center text-slate-500">No Recent News Available</p>
            @endif
        </div>

        {{-- MIDDLE: round icon --}}
        <div class="hidden lg:flex lg:flex-col lg:items-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-dotted border-[#0045B5] bg-white text-2xl text-[#0045B5] shadow-[0_0_0_6px_rgba(250,204,21,0.25)]">
                <i class="fas fa-bullhorn"></i>
            </span>
            <span class="mt-4 w-px flex-1 bg-gradient-to-b from-[#0045B5]/30 to-transparent"></span>
        </div>

        {{-- RIGHT: About --}}
        <div class="min-w-0">
            <h2 class="text-3xl font-bold text-[#0045B5] md:text-4xl lg:text-[2rem]">About, Sudarshan Central School</h2>
            <span class="two-tone-line mt-3 block w-96 max-w-full"></span>

            {{-- School's own About text (same as the start of the About page) --}}
            <p class="mt-6 text-justify text-base leading-8 text-slate-700">
                Sudarshan Central School is committed to providing a supportive and engaging learning environment where
                every child gets the opportunity to learn, participate and grow. Managed by Acharya Sudarshan Foundation,
                the school combines the CBSE curriculum with classroom learning, practical exploration, co-curricular
                activities and value-based education.
            </p>
            <p class="mt-4 text-justify text-base leading-8 text-slate-700">
                We believe that every child has unique potential. Through the guidance of our teachers and the
                cooperation of parents, we work towards building a strong foundation for lifelong learning.
            </p>

            <div class="mt-6 flex flex-wrap gap-x-8 gap-y-3 text-sm">
                <span class="flex items-center gap-2 font-semibold text-[#0045B5]"><i class="fas fa-calendar-check text-yellow-500"></i> Since 1 November 2002</span>
                <span class="flex items-center gap-2 font-semibold text-[#0045B5]"><i class="fas fa-award text-yellow-500"></i> 24 Years of Service</span>
                <span class="flex items-center gap-2 font-semibold text-[#0045B5]"><i class="fas fa-book-open text-yellow-500"></i> CBSE Curriculum</span>
            </div>

            <a href="{{ url('about-school') }}"
                class="slant-btn mt-8 inline-flex items-center gap-2 bg-[#0045B5] py-3 pl-8 pr-12 font-semibold text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                About More
            </a>
        </div>

    </div>
</section>
