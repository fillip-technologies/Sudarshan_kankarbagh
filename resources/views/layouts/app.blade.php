<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=JetBrains+Mono&display=swap"
        rel="stylesheet" />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="google-site-verification" content="h9RGlaCYZzHlDmJLPZGqzrECJUlpiHJqQoJ3fl2bWG0" />


    <title>@yield('title', 'Sudarshan Central School')</title>
    <meta name="description" content="@yield('meta_description', 'Default website description here.')">

    {{-- Search-engine details (schema.org). Now the school's own website, logo, phones and address. --}}
    @php
        $schoolSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'School',
            'name' => 'Sudarshan Central School',
            'url' => url('/'),
            'logo' => asset('sudharsan-logo.png'),
            'image' => asset('facilities/campus-1.jpg'),
            'email' => 'principalscskankarbagh@gmail.com',
            'telephone' => ['+91 9204759402', '+91 9204759408'],
            'foundingDate' => '2002-11-01',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Chandmari Road, Kankarbagh',
                'addressLocality' => 'Patna',
                'postalCode' => '800020',
                'addressRegion' => 'Bihar',
                'addressCountry' => 'IN',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schoolSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>


    {{-- Allow page specific meta (canonical / og / twitter) --}}
    @yield('meta')

</head>

<body class="m-0 p-0 overflow-x-hidden font-['Poppins',sans-serif]">

    <main>
        @yield('content')
    </main>


    @include('partials.footer')

    @include('partials.enquiry')



    {{-- WhatsApp icon: connected to the school's primary mobile number (+91 9204759402). --}}
    <div id="whatsappBtn" class="fixed bottom-6 right-6 z-50">
        <a href="https://wa.me/919204759402" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
            class="inline-block text-green-600 text-5xl hover:scale-110 drop-shadow-md transition-all duration-300 ease-in-out">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    {{--
        DEMO MODE: pages that are not finished yet are still shown in the menus and buttons,
        but clicking them shows "This page is coming soon" instead of opening the page.
        - $readyPages = finished pages (they open normally). When a page is finished, add its path here.
        - Links to "#open-enquiry" open the enquiry pop-up form.
        - Files (PDF, images) always open. Phone, email, map and other outside links work as usual.
    --}}
    @php
        $readyPages = array_merge(
            ['/', '/about-school', '/mission-vision', '/founder-message', '/managing-trustee-message', '/manager-message', '/principal-message',
             '/admission-overview', '/online-registration',
             '/gallery-view', '/media-coverage', '/notices', '/contact', '/feedback', '/careers'],
            array_map(fn ($slug) => '/' . $slug, array_keys(include resource_path('data/academics.php'))),   // Academics pages
            array_map(fn ($f) => '/' . $f['slug'], include resource_path('data/facilities.php'))
        );
    @endphp
    <div id="comingSoonToast" role="status" aria-live="polite"
        class="pointer-events-none fixed bottom-6 left-1/2 z-[10000] flex -translate-x-1/2 translate-y-4 items-center gap-3 rounded-xl bg-[#0045B5] px-5 py-3 text-sm font-medium text-white opacity-0 shadow-2xl ring-2 ring-yellow-400 transition duration-300">
        <i class="fas fa-hourglass-half text-yellow-400"></i>
        <span>This page is coming soon.</span>
    </div>
    <script>
        (function () {
            const ready = @json($readyPages);
            const base = new URL(@json(url('/'))).pathname.replace(/\/$/, '');   // e.g. /sudharsan-school/public
            const toast = document.getElementById('comingSoonToast');
            let timer;

            function showToast() {
                toast.classList.remove('opacity-0', 'translate-y-4');
                clearTimeout(timer);
                timer = setTimeout(() => toast.classList.add('opacity-0', 'translate-y-4'), 2200);
            }

            function isPending(a) {
                const raw = a.getAttribute('href') || '';
                if (raw === '#') return a.title === 'Coming soon';            // menu items not made yet
                let u;
                try { u = new URL(a.href, location.href); } catch (e) { return false; }
                if (!/^https?:$/.test(u.protocol)) return false;              // tel:, mailto:
                if (u.origin !== location.origin) return false;                   // outside links work as usual
                let path = u.pathname;
                if (base && path.startsWith(base)) path = path.slice(base.length);
                path = path.replace(/\/+$/, '') || '/';
                if (/\.[a-z0-9]{2,5}$/i.test(path)) return false;              // files: PDF, images
                if (path.startsWith('/notices/')) return false;                 // single notice pages
                if (path.startsWith('/admin') || path.startsWith('/list/')) return false;
                return !ready.includes(path);
            }

            document.addEventListener('click', function (e) {
                const a = e.target.closest('a[href]');
                if (!a) return;
                if ((a.getAttribute('href') || '').endsWith('#open-enquiry')) {
                    e.preventDefault();
                    if (window.openEnquiryForm) window.openEnquiryForm();
                    return;
                }
                if (isPending(a)) {
                    e.preventDefault();
                    e.stopPropagation();
                    showToast();
                    return;
                }
                // Links written as "/page" miss the sub-folder when the site is not at the domain root
                // (e.g. localhost/sudharsan-school/public): send them to the right address.
                const u = new URL(a.href, location.href);
                if (base && u.origin === location.origin && !u.pathname.startsWith(base + '/') && u.pathname !== base
                    && !a.target && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
                    e.preventDefault();
                    location.href = base + u.pathname + u.search + u.hash;
                }
            }, true);
        })();
    </script>


    <!-- Admission poster popup. Shown once per session; closing it (or clicking it) opens the enquiry form. -->
    <div id="adPopup" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/60 p-3 backdrop-blur-sm">
        <div class="relative w-[min(92vw,86vh,36rem)] overflow-hidden rounded-2xl bg-white shadow-2xl shadow-black/50">
            <button id="closeAd" type="button" aria-label="Close"
                class="absolute right-3 top-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-[#0045B5] shadow-lg ring-1 ring-black/10 transition hover:bg-yellow-400 focus-visible:ring-4 focus-visible:ring-yellow-400">
                <i class="fas fa-xmark text-base"></i>
            </button>

            <button id="adEnrol" type="button" aria-label="Admissions Open - Enrol Now" class="block w-full focus:outline-none">
                <img src="{{ asset('home/new-pop-up.jpeg') }}" alt="Sudarshan Central School - Admissions Open Session 2027-28"
                    class="block h-auto w-full select-none" draggable="false">
            </button>
        </div>
    </div>

    <!-- Script for ad -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const adPopup = document.getElementById("adPopup");
            const closeAd = document.getElementById("closeAd");
            const enquiryBtn = document.getElementById("enquiryBtn");
            const enquiryModal = document.getElementById("enquiryModal");


            const adShown = sessionStorage.getItem("adShown");

            // Closing the ad in any way (✕, outside click, Esc, "Enrol Now") ALWAYS opens the enquiry form (on request, 2026-12-11).
            // The ad is not shown if the enquiry form is already open (it used to cover it and catch the form's ✕ click).
            const enquiryOpen = () => enquiryModal && !enquiryModal.classList.contains("hidden");

            if (!adShown) {
                setTimeout(() => {
                    if (enquiryOpen()) return;               // visitor is already filling the form
                    adPopup.classList.remove("hidden"); adPopup.classList.add("flex");
                    sessionStorage.setItem("adShown", "true");
                }, 800);
            }

            // Close the ad, then open the enquiry form (only if the ad was actually showing)
            function closeAdThenEnquiry() {
                if (adPopup.classList.contains("hidden")) return;
                adPopup.classList.add("hidden"); adPopup.classList.remove("flex");
                if (window.openEnquiryForm) window.openEnquiryForm();
            }

            closeAd.addEventListener("click", closeAdThenEnquiry);

            const adEnrol = document.getElementById("adEnrol");
            if (adEnrol) adEnrol.addEventListener("click", closeAdThenEnquiry);

            adPopup.addEventListener("click", (e) => {
                if (e.target === adPopup) closeAdThenEnquiry();
            });

            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape") closeAdThenEnquiry();
            });
        });
    </script>


    <!-- Script for the menu bar -->
    <script>
        function toggleDrawer() {
            const drawer = document.querySelector('#drawer');
            if (drawer) {
                drawer.classList.toggle('translate-x-full');
                drawer.classList.toggle('translate-x-0');
            }
        }
    </script>

    <!-- "Enquiry Now" buttons (id="enquiryBtn" or class="js-open-enquiry") open the enquiry form.
         Closing it (✕, outside click, Esc) is handled once, in partials/enquiry.blade.php. -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('#enquiryBtn, .js-open-enquiry').forEach(btn =>
                btn.addEventListener('click', () => window.openEnquiryForm && window.openEnquiryForm()));
        });
    </script>


</body>

</html>
