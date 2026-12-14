{{--
    Homepage "Awards & Recognition" section (after Mission, Vision & Philosophy).
    Layout follows the 2-column split band UI: heading + two paragraphs on the left,
    photo (public/home/award.jpg) on the right, over the brand blue #0045B5 background.
--}}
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

        <div class="mt-8 lg:mt-0">
            <img src="{{ asset('home/award.jpg') }}"
                alt="Award and recognition received by Sudarshan Central School" loading="lazy"
                class="aspect-[4/3] w-full object-cover object-[50%_18%] shadow-xl">
        </div>
    </div>
</section>
