{{--
    Site header (UI only). Two rows: logo + login on top, main navigation + social icons below.
    All links/labels are the same ones used in the slide-out drawer (shared/menu) and the old header.
    Props:
      loginUrl : URL of the LOGIN button (each place keeps the URL it used before)
      utility  : show Mandatory Public Disclosure + Career in the top bar (all pages since 2026-12-11)
--}}
@props(['loginUrl' => '#', 'utility' => true])

@php

    $menu = [
        ['label' => 'About Us', 'items' => [
            ['About School', '/about-school'],
            ['Mission & Vision', '/mission-vision'],
            ['Founder\'s Message', '/founder-message'],
            ['Managing Trustee\'s Message', '/managing-trustee-message'],
            ['Manager\'s Message', '/manager-message'],
            // ['Meet the Director', '/director-message'],  (hidden 2026-12-10)
            ['Meet the Principal', '/principal-message'],
            // ['Meet the Headmistress', '/headmistress-message'],  (hidden 2026-12-10)
            // ['Our Educators', '/our-team'],  (hidden 2026-12-10)
        ]],
        // Academics (updated 2026-12-10). '#' = page not made yet; put its URL here when it is.
        // Old items (PPSP, PSP & MSP, SSP & SSSP, Academic Principles, Examination, Annual Calendar,
        // Transfer Certificate, Alumni Registration, Student Leadership, Academic Achievers, RTE) removed from the menu; their pages still exist.
        ['label' => 'Academics', 'items' => [
            ['Activity Calendar', '/activity-calendar'],
            ['Education Policy', '/education-policy'],
            ['Educational Excursions', '/educational-excursions'],
            ['Fee Structure', '/fee-structure'],
        ]],
        // Navbar order (2026-12-10): Home, About Us, Academics, Feedback, Facilities, News & Events, Image Gallery, Admission, Contact Us.
        // An entry with 'href' is a plain link; one with 'items' is a dropdown. '#' = page not made yet.
        // Removed from the navbar: Co-Curricular (Sports, Clubs & Societies, IAYP, PASCH, House System, Star Achievers)
        // and Download (BLISS, Literati, Campus Chronicles, Litera Times). Their pages still exist.
        ['label' => 'Feedback', 'href' => '/feedback'],
        // Facilities list comes from resources/data/facilities.php
        ['label' => 'Facilities', 'items' => array_map(
            fn ($f) => [$f['title'], '/' . $f['slug']],
            include resource_path('data/facilities.php')
        )],
        ['label' => 'News & Events', 'items' => [
            ['Notices', '/notices'],
            ['Media Coverage', '/media-coverage'],
        ]],
        ['label' => 'Image Gallery', 'href' => '/gallery-view'],
        ['label' => 'Admission', 'items' => [
            ['Admission Process', '/admission-overview'],
            ['Admission Enquiry', '#open-enquiry'],   // opens the enquiry pop-up form
            ['Online Registration', '/online-registration'],   // AdmissionController, saved to Admin > Admission Registrations
        ]],
    ];

    $social = [
        ['https://www.facebook.com/share/1e5ExEnQFz/', 'fab fa-facebook-f', '#1877F2', 'Facebook'],
        ['https://www.instagram.com/scskankarbagh20/', 'fab fa-instagram', '#E4405F', 'Instagram'],
        ['https://youtube.com/@scskbagh?si=PyrBf_sWCz4iwly4', 'fab fa-youtube', '#FF0000', 'YouTube'],
        ['https://www.linkedin.com/in/sudarshan-central-school-867800417?utm_source=share_via&utm_content=profile&utm_medium=member_android', 'fab fa-linkedin-in', '#0A66C2', 'LinkedIn'],
        ['https://x.com/SCSKANKARBAGH20', 'fab fa-twitter', '#1DA1F2', 'Twitter'],
    ];

    $isActive = fn(string $path) => request()->is(ltrim($path, '/'));
    // Site paths ("/notices") go through url() so they work in a sub-folder too; '#' and full URLs are left as they are
    $link = fn(string $href) => str_starts_with($href, '/') ? url($href) : $href;
@endphp

<style>
    [x-cloak] { display: none !important; }
    .site-header-pattern { background-color: #ffffff; }
    </style>

{{-- Phones/tablets (below xl): sticky. -top-9 (36px = blue top bar height) lets the top bar scroll away while the white bar stays. Desktop unchanged. --}}
<header class="sticky -top-9 z-50 w-full bg-white shadow-md xl:relative xl:top-auto">

    {{-- Top bar: moving alert + utility links + social icons (all pages) --}}
    @if ($utility || count($social))
    <div class="bg-[#0045B5] text-white text-xs sm:text-sm {{ count($social) ? '' : 'hidden md:block' }}">
        <div class="w-full flex items-center gap-4 px-4 sm:px-6 xl:px-8 py-1.5">

            {{-- Moving alert (left, fills the empty space). Edit the text in $alerts. Pauses on hover; clicking opens the enquiry form. --}}
            @php
                $alerts = [
                    ['fa-bullhorn', 'Admissions Open for Session 2027–28'],
                    ['fa-child-reaching', 'Pre-Nursery to Class VIII'],
                    ['fa-school', 'CBSE Curriculum, Kankarbagh, Patna'],
                    ['fa-phone', 'Call +91 9204759402 / +91 9204759408'],
                ];
            @endphp
            <div class="flex min-w-0 flex-1 items-center gap-3">
                <span class="hidden shrink-0 items-center gap-1.5 rounded bg-yellow-400 px-2 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#0045B5] sm:inline-flex">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-red-600"></span> Alert
                </span>
                <button type="button" onclick="openEnquiryForm()" aria-label="Admissions Open for Session 2027–28. Open the enquiry form"
                    class="ticker relative min-w-0 flex-1 overflow-hidden text-left [mask-image:linear-gradient(to_right,transparent,#000_3%,#000_97%,transparent)]">
                    <span class="ticker-track inline-flex whitespace-nowrap">
                        @for ($copy = 0; $copy < 2; $copy++)
                            <span class="inline-flex items-center" @if ($copy) aria-hidden="true" @endif>
                                @foreach ($alerts as [$fa, $text])
                                    <span class="inline-flex items-center gap-2 px-6 {{ $loop->first ? 'font-semibold text-yellow-300' : '' }}">
                                        <i class="fas {{ $fa }} text-[11px] text-yellow-300"></i>{{ $text }}
                                    </span>
                                    <span class="text-white/40">✦</span>
                                @endforeach
                            </span>
                        @endfor
                    </span>
                </button>
            </div>
            <style>
                .ticker-track { animation: ticker-move 28s linear infinite; }
                .ticker:hover .ticker-track, .ticker:focus .ticker-track { animation-play-state: paused; }
                @keyframes ticker-move { from { transform: translateX(0); } to { transform: translateX(-50%); } }
                @media (prefers-reduced-motion: reduce) { .ticker-track { animation: none; } }
            </style>

            <div class="flex shrink-0 items-center">
            @if ($utility)
                <div class="hidden md:flex items-center space-x-5">
                    <a href="{{ url('/mandatory-disclosure') }}" class="hover:text-sky-300 transition">Mandatory Public Disclosure</a>
                    <a href="{{ url('/careers') }}" class="hover:text-sky-300 transition">Career</a>

                    {{-- Hidden for now (on request, 2026-12-10): Gallery, Alumni, Results and the Download dropdown.
                         Gallery is still in the main menu. Remove this comment block to show them again.
                    <a href="{{ url('/gallery-view') }}" class="hover:text-sky-300 transition">Gallery</a>
                    <a href="{{ url('/alumni-registration') }}" class="hover:text-sky-300 transition">Alumni</a>
                    <a href="{{ url('/view-result') }}" class="hover:text-sky-300 transition">Results</a>
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" @click="open = !open" class="flex items-center gap-1 hover:text-sky-300 transition focus:outline-none">
                            Download
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition x-cloak
                            class="absolute right-0 mt-2 w-44 bg-[#0045B5] text-white shadow-xl ring-1 ring-white/10 z-50">
                            <a href="{{ url('/bliss') }}" class="block px-4 py-2 text-sm hover:bg-white hover:text-[#0045B5]">BLISS</a>
                            <a href="{{ url('/literati') }}" class="block px-4 py-2 text-sm hover:bg-white hover:text-[#0045B5]">Literati</a>
                            <a href="{{ url('/campus-chronicles') }}" class="block px-4 py-2 text-sm hover:bg-white hover:text-[#0045B5]">Campus Chronicles</a>
                            <a href="{{ url('/litera-times') }}" class="block px-4 py-2 text-sm hover:bg-white hover:text-[#0045B5]">Litera Times</a>
                        </div>
                    </div>
                    --}}
                </div>
                @if (count($social))
                    <span class="hidden md:block mx-4 h-4 w-px bg-white/30"></span>
                @endif
            @endif

            {{-- Social icons --}}
            @if (count($social))
                <div class="flex items-center gap-2">
                    @foreach ($social as [$href, $icon, $color, $name])
                        <a href="{{ $href }}" @if ($href !== '#') target="_blank" rel="noopener" @else onclick="return false;" @endif aria-label="{{ $name }}"
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-white/10 text-white text-[11px] hover:bg-white hover:text-[#0045B5] hover:scale-110 transition">
                            <i class="{{ $icon }}"></i>
                        </a>
                    @endforeach
                </div>
            @endif
            </div>{{-- /right side of top bar --}}
        </div>
    </div>
    @endif

    {{-- Single row: logo (left) | main navigation (middle) | social + login + hamburger (right) --}}
    <div class="bg-white">
        <div class="w-full flex items-stretch justify-between gap-4 px-4 sm:px-6 xl:px-8">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="shrink-0 flex items-center py-2 ml-2 sm:ml-4 xl:ml-6">{{-- ml-*: logo moved a little right (2026-12-11) --}}
                <img src="{{ asset('sudharsan-logo.png') }}" alt="Logo" class="h-16 sm:h-20 xl:h-[5.5rem] w-auto">
            </a>

            {{-- Main navigation (desktop, same line as the logo) --}}
            <nav class="hidden xl:flex flex-1 items-stretch justify-center" aria-label="Main navigation">
                <a href="{{ url('/') }}"
                    class="flex items-center px-2.5 2xl:px-4 text-[13px] font-semibold uppercase tracking-wide transition-colors hover:text-red-600 border-b-4 {{ request()->is('/') ? 'text-[#0045B5] border-yellow-400' : 'text-slate-700 border-transparent' }}">
                    Home
                </a>

                @foreach ($menu as $group)
                    @if (isset($group['href']))
                        {{-- Plain link (no dropdown) --}}
                        <a href="{{ $link($group['href']) }}" @if ($group['href'] === '#') onclick="return false;" title="Coming soon" @endif
                            class="flex items-center px-2.5 2xl:px-4 text-[13px] font-semibold uppercase tracking-wide transition-colors hover:text-red-600 border-b-4 {{ $group['href'] !== '#' && $isActive($group['href']) ? 'text-[#0045B5] border-yellow-400' : 'text-slate-700 border-transparent' }}">
                            {{ $group['label'] }}
                        </a>
                        @continue
                    @endif
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative flex items-stretch">
                        <button type="button" @click="open = !open"
                            class="flex items-center gap-1 px-2.5 2xl:px-4 text-[13px] font-semibold uppercase tracking-wide text-slate-700 border-b-4 border-transparent hover:text-red-600 focus:outline-none transition-colors"
                            :class="open ? 'text-red-600 border-yellow-400' : ''">
                            {{ $group['label'] }}
                            <i class="fas fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                            class="absolute left-0 top-full z-50 min-w-[16rem] rounded-b-lg border-t-4 border-yellow-400 bg-white shadow-2xl ring-1 ring-black/5">
                            <ul class="py-2">
                                @foreach ($group['items'] as [$text, $href])
                                    <li>
                                        <a href="{{ $link($href) }}" @if ($href === '#') onclick="return false;" title="Coming soon" @endif
                                            class="block px-5 py-2 text-sm text-slate-700 hover:bg-[#0045B5] hover:text-white transition-colors {{ $isActive($href) ? 'font-semibold text-[#0045B5]' : '' }}">
                                            {{ $text }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach

                <a href="{{ url('/contact') }}"
                    class="flex items-center px-2.5 2xl:px-4 text-[13px] font-semibold uppercase tracking-wide transition-colors hover:text-red-600 border-b-4 {{ request()->is('contact') ? 'text-[#0045B5] border-yellow-400' : 'text-slate-700 border-transparent' }}">
                    Contact Us
                </a>
            </nav>

            {{-- Right side --}}
            <div class="flex items-center gap-3 sm:gap-4 py-2">

                {{-- Admission Enquiry (replaced the LOGIN button, 2026-12-10): opens the enquiry pop-up form
                     (partials/enquiry.blade.php, saved to Admin > Enquiry Forms). Old button: <a href="{{ $loginUrl }}">LOGIN</a> --}}
                <button type="button" onclick="openEnquiryForm()"
                    class="relative inline-flex items-center gap-2 rounded-lg bg-[#0045B5] px-3.5 sm:px-5 py-2.5 text-xs sm:text-sm font-semibold uppercase tracking-wide text-white shadow-md hover:bg-yellow-400 hover:text-[#0045B5] transition-colors duration-300">
                    <i class="fas fa-file-pen"></i>
                    <span class="hidden sm:inline">Admission Enquiry</span><span class="sm:hidden">Enquiry</span>
                </button>

                {{-- Hamburger: opens the slide-out drawer (below the desktop breakpoint) --}}
                <button type="button" onclick="toggleDrawer()" aria-label="Open menu"
                    class="xl:hidden rounded-lg border border-[#0045B5]/20 bg-white p-2 text-[#0045B5] shadow-sm hover:bg-[#0045B5] hover:text-white transition-colors focus:outline-none">
                    <svg class="w-7 h-7 sm:w-9 sm:h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>
