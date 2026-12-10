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



    {{-- WhatsApp icon: number removed for now (it was a placeholder). To make it work, set
         href="https://wa.me/91XXXXXXXXXX" target="_blank" rel="noopener" and remove onclick. --}}
    <div id="whatsappBtn" class="fixed bottom-6 left-6 z-50 hidden">
        <a href="#" onclick="return false;" aria-label="WhatsApp"
            class="text-green-600 text-4xl hover:text-6xl transition-all duration-300 ease-in-out">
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
            ['/', '/about-school', '/mission-vision', '/founder-message', '/manager-message', '/principal-message',
             '/gallery-view', '/notices', '/contact'],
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

    <div id="scrollToTop" class="fixed bottom-6 right-6 z-50 hidden">
        <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="bg-[#0045B5] hover:bg-yellow-400 hover:text-[#0045B5] text-white text-base md:text-lg sm:px-4 sm:py-2  px-3 py-1.5 rounded-full shadow-lg transition duration-300">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>



    <!-- Admission poster popup. Shown once per session; closing it (or "Enrol Now") opens the enquiry form. -->
    <div id="adPopup" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/60 p-3 backdrop-blur-sm">
        <div class="relative w-[min(92vw,calc(88vh*1.03),38rem)] overflow-hidden rounded-[2.9%] bg-white shadow-2xl shadow-black/50"
            style="aspect-ratio: 1210 / 1168;">

            <img src="{{ asset('home/pop-upphoto.png') }}" alt="Admissions Open for Academic Session 2027-28"
                class="absolute max-w-none select-none"
                style="width: 103.64%; left: -1.818%; top: -3.596%;" draggable="false">

            <!-- Clickable close mark (sits over the X drawn on the poster) -->
            <button id="closeAd" type="button" aria-label="Close"
                class="absolute rounded-full outline-none transition hover:bg-black/10 focus-visible:ring-4 focus-visible:ring-[#0045B5]/60"
                style="left: 92.6%; top: 2.2%; width: 5.4%; aspect-ratio: 1 / 1;"></button>

            <!-- Clickable "Enrol Now" (sits over the button drawn on the poster) -->
            <button id="adEnrol" type="button" aria-label="Enrol Now"
                class="absolute rounded-full outline-none transition hover:bg-white/15 focus-visible:ring-4 focus-visible:ring-white/80"
                style="left: 31%; top: 86%; width: 38%; height: 9.4%;"></button>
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

            if (!adShown) {
                setTimeout(() => {
                    adPopup.classList.remove("hidden"); adPopup.classList.add("flex");
                }, 800);

                sessionStorage.setItem("adShown", "true");
            }

            // Open the enquiry form popup
            function openEnquiry() {
                if (enquiryModal) {
                    enquiryModal.classList.remove("hidden");
                    enquiryModal.classList.add("flex");
                }
            }

            // Close the ad popup, then show the enquiry form popup
            function closeAdThenEnquiry() {
                if (adPopup.classList.contains("hidden")) return;
                adPopup.classList.add("hidden"); adPopup.classList.remove("flex");
                openEnquiry();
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

            // (the old "Enquiry Now" button inside the ad is commented out, so it may not exist)
            if (enquiryBtn) {
                enquiryBtn.addEventListener("click", closeAdThenEnquiry);
            }
        });
    </script>


    <!-- Script to Show/Hide on Scroll -->
    <script>
        const scrollToTopBtn = document.getElementById("scrollToTop");
        const whatsappBtn = document.getElementById("whatsappBtn");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                scrollToTopBtn.classList.remove("hidden");
                whatsappBtn.classList.remove("hidden");
            } else {
                scrollToTopBtn.classList.add("hidden");
                whatsappBtn.classList.add("hidden");
            }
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

    <!-- Script for the enquiry form -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('enquiryBtn');
            const modal = document.getElementById('enquiryModal');
            const closeBtn = document.getElementById('closeModal');

            if (!btn || !modal || !closeBtn) return;

            btn.addEventListener('click', () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });

            closeBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });

            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        });
    </script>


</body>

</html>
