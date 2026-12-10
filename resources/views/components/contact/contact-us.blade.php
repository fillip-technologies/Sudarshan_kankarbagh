{{--
    Contact page: 3 contact cards (address, phones, email), then the shared
    "Get in Touch" enquiry form + map (components/shared/enquiry-map.blade.php, same as the homepage).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@php
    $address = 'Sudarshan Central School, Chandmari Road, Kankarbagh, Patna-20, Bihar';
    $cards = [
        ['fa-location-dot', 'Visit Us', [[$address . '.', 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address)]]],
        ['fa-phone', 'Call Us', [['+91 9204759402', 'tel:+919204759402'], ['+91 9204759408', 'tel:+919204759408']]],
        ['fa-envelope', 'Email Us', [['principalscskankarbagh@gmail.com', 'mailto:principalscskankarbagh@gmail.com']]],
    ];
@endphp

<section class="w-full bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">We Are Here to Help</p>
            <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Contact Us</h1>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach ($cards as [$fa, $label, $lines])
                <div class="group rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg hover:ring-[#0045B5]">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#0045B5] text-xl text-yellow-400 transition group-hover:bg-yellow-400 group-hover:text-[#0045B5]">
                        <i class="fas {{ $fa }}"></i>
                    </span>
                    <h2 class="mt-4 text-lg font-bold text-[#0045B5]">{{ $label }}</h2>
                    <div class="mt-2 space-y-1 text-slate-600">
                        @foreach ($lines as [$text, $href])
                            <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif
                                class="block break-words hover:text-[#0045B5]">{{ $text }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-shared.enquiry-map kicker="Write to Us" title="Send Us a Message" />
