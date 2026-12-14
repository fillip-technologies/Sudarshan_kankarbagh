{{--
    Founder's message section (homepage, after the Notice Board).
    Photo: public/home/founder-image.jpg
    Colours: brand blue #0045B5 + white only.
--}}
<section id="founder-message" class="w-full overflow-hidden bg-white py-14 sm:py-16 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 md:grid-cols-[20rem_1fr] md:gap-14 lg:grid-cols-[24rem_1fr] lg:gap-20">

        {{-- Photo --}}
        <div class="relative mx-auto w-full max-w-xs sm:max-w-sm md:max-w-none">
            <span class="absolute -bottom-4 -right-4 h-full w-full rounded-3xl bg-[#0045B5] sm:-bottom-5 sm:-right-5"></span>
            <span class="absolute -left-5 -top-5 h-24 w-24 rounded-full bg-[#0045B5]/10 sm:h-32 sm:w-32"></span>
            <img src="{{ asset('home/founder-image.jpg') }}" alt="Acharya Shri Sudarshan Ji Maharaj" loading="lazy"
                class="relative aspect-square w-full rounded-3xl object-cover object-top shadow-2xl shadow-[#0045B5]/20 ring-4 ring-white">
        </div>

        {{-- Message --}}
        <div class="relative">
            <i class="fas fa-quote-left pointer-events-none absolute -top-4 right-0 text-6xl text-[#0045B5]/10 md:-top-8 md:text-8xl"></i>

            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#0045B5]">Founder's Message</p>
            <h2 class="mt-3 border-l-4 border-[#0045B5] pl-4 text-3xl font-bold leading-tight text-slate-900 md:text-4xl">
                Acharya Shri Sudarshan Ji Maharaj
            </h2>

            <div class="mt-6 space-y-5 text-left text-base leading-relaxed text-slate-600 md:text-lg">
                <p>
                    Education is the foundation of a progressive and enlightened society. Established on 1st
                    November 2002, Sudarshan Central School, Kankarbagh, Patna, was founded with a
                    vision to provide quality education to every child, irrespective of academic abilities or
                    background.
                </p>
                <p>
                    The institution believes that every child deserves equal opportunities to learn, grow, and
                    achieve their fullest potential. With a commitment to knowledge, values, discipline, and
                    holistic development, Sudarshan Central School continues to nurture young minds and
                    shape a brighter future.
                </p>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <span class="h-0.5 w-14 rounded-full bg-[#0045B5]"></span>
                <div>
                    <p class="text-lg font-bold text-[#0045B5]">Acharya Shri Sudarshan Ji Maharaj</p>
                    <p class="text-sm font-medium uppercase tracking-wider text-slate-500">Founder</p>
                </div>
            </div>
        </div>

    </div>
</section>
