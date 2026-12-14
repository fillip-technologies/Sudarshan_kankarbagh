{{--
    Site footer (all pages). Master font (Poppins from the layout), colours blue #0045B5 / white / yellow.
    Columns: logo + about | quick links | facilities | contact (address, phones, email).
    Social icons: school social profile URLs in $social.
--}}
@php
    $phones = ['+91 9204759402', '+91 9204759408'];
    $email = 'principalscskankarbagh@gmail.com';
    $address = 'Sudarshan Central School, Chandmari Road, Kankarbagh, Patna-20, Bihar.';

    $quickLinks = [
        ['About Us', url('about-school')],
        ['Notices', url('notices')],
        ['Admission Process', url('admission-overview')],
        ['Mandatory Disclosure', url('mandatory-disclosure')],
        // ['Our Team', url('our-team')],  (hidden 2026-12-10 with Our Educators)
        ['Gallery', url('gallery-view')],
        ['Careers', url('careers')],
        ['Contact Us', url('contact')],
    ];

    $facilityLinks = array_map(
        fn ($f) => [$f['title'], url($f['slug'])],
        array_slice(include resource_path('data/facilities.php'), 0, 8)
    );

    $social = [
        ['https://www.facebook.com/share/1e5ExEnQFz/', 'fab fa-facebook-f', 'Facebook'],
        ['https://www.instagram.com/scskankarbagh20/', 'fab fa-instagram', 'Instagram'],
        ['https://youtube.com/@scskbagh?si=PyrBf_sWCz4iwly4', 'fab fa-youtube', 'YouTube'],
        ['https://www.linkedin.com/in/sudarshan-central-school-867800417?utm_source=share_via&utm_content=profile&utm_medium=member_android', 'fab fa-linkedin-in', 'LinkedIn'],
        ['https://x.com/SCSKANKARBAGH20', 'fab fa-twitter', 'Twitter'],
    ];
@endphp

<footer class="bg-[#0045B5] text-sm text-blue-100">
    <div class="h-1 w-full bg-yellow-400"></div>

    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-x-6 gap-y-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.3fr_0.8fr_0.9fr_1.2fr] lg:gap-8 lg:px-10">

        {{-- Logo + about --}}
        <div class="col-span-2 lg:col-span-1">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="shrink-0 rounded-full bg-white p-1 shadow-md">
                    <img src="{{ asset('sudharsan-logo.png') }}" alt="Sudarshan Central School logo" class="h-20 w-20 rounded-full object-contain" loading="lazy">
                </span>
                <span>
                    <span class="block text-lg font-bold leading-tight text-white">Sudarshan Central School</span>
                    <span class="block text-xs text-yellow-300">Kankarbagh, Patna</span>
                </span>
            </a>
            <p class="mt-5 leading-7">
                Managed by Acharya Sudarshan Foundation since 2002, providing quality, value-based CBSE education so that
                financial barriers never become a child's barrier to success.
            </p>
            <div class="mt-5 flex gap-2">
                @foreach ($social as [$href, $icon, $label])
                    <a href="{{ $href }}" @if ($href !== '#') target="_blank" rel="noopener" @else onclick="return false;" @endif aria-label="{{ $label }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                        <i class="{{ $icon }}"></i>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Quick links --}}
        <div>
            <h3 class="text-base font-semibold text-white">Quick Links</h3>
            <span class="mt-2 block h-0.5 w-10 bg-yellow-400"></span>
            <ul class="mt-4 space-y-2.5">
                @foreach ($quickLinks as [$label, $href])
                    <li>
                        <a href="{{ $href }}" class="group inline-flex items-center gap-2 transition hover:text-yellow-300">
                            <i class="fas fa-angle-right text-xs text-yellow-400 transition group-hover:translate-x-0.5"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Facilities --}}
        <div>
            <h3 class="text-base font-semibold text-white">Facilities</h3>
            <span class="mt-2 block h-0.5 w-10 bg-yellow-400"></span>
            <ul class="mt-4 space-y-2.5">
                @foreach ($facilityLinks as [$label, $href])
                    <li>
                        <a href="{{ $href }}" class="group inline-flex items-center gap-2 transition hover:text-yellow-300">
                            <i class="fas fa-angle-right text-xs text-yellow-400 transition group-hover:translate-x-0.5"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Contact --}}
        <div class="col-span-2 lg:col-span-1">
            <h3 class="text-base font-semibold text-white">Contact Us</h3>
            <span class="mt-2 block h-0.5 w-10 bg-yellow-400"></span>
            <ul class="mt-4 space-y-4">
                <li class="flex gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-[#0045B5]"><i class="fas fa-location-dot"></i></span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-yellow-300">Address</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener"
                            class="leading-6 text-white transition hover:text-yellow-300">{{ $address }}</a>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-[#0045B5]"><i class="fas fa-phone"></i></span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-yellow-300">Phone Numbers</p>
                        @foreach ($phones as $phone)
                            <a href="tel:{{ str_replace(' ', '', $phone) }}" class="block leading-6 text-white transition hover:text-yellow-300">{{ $phone }}</a>
                        @endforeach
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-[#0045B5]"><i class="fas fa-envelope"></i></span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-yellow-300">Email</p>
                        <a href="mailto:{{ $email }}" class="block break-all leading-6 text-white transition hover:text-yellow-300">{{ $email }}</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-white/15 bg-[#003a99]">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-center text-xs text-blue-100 sm:px-6 md:flex-row md:text-left lg:px-10">
            <p>© {{ date('Y') }} Sudarshan Central School, Kankarbagh, Patna. All rights reserved.</p>
            <p>
                Designed and developed by
                <a href="https://filliptechnologies.com/" target="_blank" rel="noopener" class="font-medium text-yellow-300 hover:underline">Fillip Technologies</a>
            </p>
        </div>
    </div>
</footer>
