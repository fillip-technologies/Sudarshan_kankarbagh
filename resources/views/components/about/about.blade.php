{{--
    About page (/about-school). Content: the school's own text (About Us, Our History, Purpose and Inspiration).
    Photos: public/facilities/campus-2.jpg (About Us), public/facilities/campus-1.jpg (page banner, set in
    pages/about/about-school.blade.php), public/home/acharyaji.jpg (Purpose and Inspiration).
    Font: the layout's master Poppins only. Colours: blue #0045B5, white, yellow.
    The old content (another school's text and photos) was removed.
--}}
@php
    $learning = [
        ['Classrooms', 'fa-chalkboard-user', url('smart-classes')],
        ['Laboratories', 'fa-flask', url('laboratory')],
        ['Library', 'fa-book-open', url('library')],
        ['Computer Facilities', 'fa-desktop', url('computer-lab')],
        ['Activity-based Learning', 'fa-puzzle-piece', url('classroom-activity')],
    ];
    $facts = [
        ['fa-calendar-check', '1 November 2002', 'Established'],
        ['fa-award', '24 Years', 'of Service'],
        ['fa-book', 'CBSE', 'Curriculum'],
        ['fa-hands-holding-child', 'Acharya Sudarshan', 'Foundation'],
    ];
@endphp

{{-- 1. ABOUT US --}}
<section class="w-full bg-white py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:gap-14">

        <div class="relative mx-auto w-full max-w-md lg:max-w-none">
            <div class="absolute -left-3 -top-3 h-24 w-24 bg-yellow-400 sm:-left-4 sm:-top-4"></div>
            <div class="absolute -bottom-3 -right-3 h-24 w-24 bg-[#0045B5] sm:-bottom-4 sm:-right-4"></div>
            <img src="{{ asset('facilities/campus-2.jpg') }}" alt="Sudarshan Central School campus"
                class="relative aspect-[4/5] w-full object-cover shadow-lg">
            <div class="absolute bottom-5 left-5 bg-[#0045B5] px-4 py-3 text-white shadow-lg">
                <p class="text-2xl font-bold leading-none text-yellow-300">2002</p>
                <p class="mt-1 text-xs font-medium uppercase tracking-wider">Since</p>
            </div>
        </div>

        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">About Us</p>
            <h2 class="mt-2 border-l-4 border-yellow-400 pl-4 text-3xl font-bold text-[#0045B5] md:text-4xl">
                Sudarshan Central School
            </h2>

            <div class="mt-6 space-y-4 text-base md:text-justify leading-8 text-slate-700">
                <p>
                    Sudarshan Central School is committed to providing a supportive and engaging learning environment
                    where every child gets the opportunity to learn, participate and grow.
                </p>
                <p>
                    Managed by <strong class="font-semibold text-[#0045B5]">Acharya Sudarshan Foundation</strong>, the
                    school combines the CBSE curriculum with classroom learning, practical exploration, co-curricular
                    activities and value-based education. Our classrooms, laboratories, library, computer facilities and
                    activity-based learning opportunities help students develop academic understanding alongside
                    essential life skills.
                </p>
                <p>
                    We believe that every child has unique potential. Through the guidance of our teachers and the
                    cooperation of parents, we work towards building a strong foundation for lifelong learning.
                </p>
            </div>

            <div class="mt-6 flex flex-wrap gap-2">
                @foreach ($learning as [$label, $icon, $href])
                    <a href="{{ $href }}"
                        class="inline-flex items-center gap-2 rounded-full border border-[#0045B5]/20 bg-[#F5F8FD] px-3 py-1.5 text-sm font-medium text-[#0045B5] transition hover:border-[#0045B5] hover:bg-[#0045B5] hover:text-white">
                        <i class="fas {{ $icon }} text-xs text-yellow-500"></i> {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- KEY FACTS --}}
<section class="w-full bg-[#0045B5] py-8">
    <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 px-4 sm:px-6 md:grid-cols-4">
        @foreach ($facts as [$icon, $big, $small])
            <div class="flex items-center gap-3 text-white">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white/10 text-xl text-yellow-300">
                    <i class="fas {{ $icon }}"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-base font-bold leading-tight md:text-lg">{{ $big }}</p>
                    <p class="text-sm text-blue-100">{{ $small }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 2. OUR HISTORY --}}
<section class="w-full bg-[#F5F8FD] py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.25fr_0.75fr] lg:gap-14">

        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">Our History</p>
            <h2 class="mt-2 border-l-4 border-yellow-400 pl-4 text-3xl font-bold text-[#0045B5] md:text-4xl">
                Our Journey of Knowledge and Education
            </h2>

            <div class="mt-6 space-y-4 text-base md:text-justify leading-8 text-slate-700">
                <p>
                    Sudarshan Central School was established on <strong class="font-semibold text-[#0045B5]">1 November
                    2002</strong> under the guidance of Acharya Sudarshan Foundation, with a strong belief that no child
                    should ever be deprived of education because of financial limitations. With this purpose, the school
                    was established to provide quality, value-based education in an environment that nurtures knowledge,
                    confidence, and character.
                </p>
                <p>
                    Inspired by the ideals of <strong class="font-semibold text-[#0045B5]">Acharya Shri Sudarshan Ji
                    Maharaj</strong>, the school began its journey with the aim of spreading knowledge and providing
                    children with opportunities to learn, grow and build a better future.
                </p>
                <p>
                    Over 24 years of excellence, the institution has continued to work towards its educational mission,
                    nurturing young learners through academic learning, discipline, cultural values and co-curricular
                    experiences.
                </p>
            </div>
        </div>

        {{-- Milestones. The school's detailed history and milestones can be added to this list. --}}
        <div class="self-start rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
            <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
                <p class="text-5xl font-bold leading-none text-[#0045B5]">24</p>
                <div>
                    <p class="font-semibold text-[#0045B5]">Years of Service</p>
                    <p class="text-sm text-slate-500">2002 to today</p>
                </div>
            </div>

            <ol class="relative mt-6 space-y-6 border-l-2 border-[#0045B5]/15 pl-6">
                <li class="relative">
                    <span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-4 border-white bg-yellow-400 ring-2 ring-yellow-400"></span>
                    <p class="text-sm font-bold text-[#0045B5]">1 November 2002</p>
                    <p class="text-sm leading-6 text-slate-600">The school is founded under the guidance of Acharya Sudarshan Foundation.</p>
                </li>
                <li class="relative">
                    <span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-4 border-white bg-[#0045B5] ring-2 ring-[#0045B5]"></span>
                    <p class="text-sm font-bold text-[#0045B5]">Our inspiration</p>
                    <p class="text-sm leading-6 text-slate-600">The ideals of Acharya Shri Sudarshan Ji Maharaj guide our work.</p>
                </li>
                <li class="relative">
                    <span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-4 border-white bg-yellow-400 ring-2 ring-yellow-400"></span>
                    <p class="text-sm font-bold text-[#0045B5]">Today</p>
                    <p class="text-sm leading-6 text-slate-600">24 years of nurturing young learners in Kankarbagh, Patna.</p>
                </li>
            </ol>
        </div>
    </div>
</section>

{{-- 3. PURPOSE AND INSPIRATION --}}
<section class="w-full bg-white py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[0.7fr_1.3fr] lg:gap-14">

        <figure class="mx-auto w-full max-w-sm">
            <div class="border-x-4 border-yellow-400 bg-[#0045B5] py-2">
                <img src="{{ asset('home/acharyaji.jpg') }}" alt="Acharya Shri Sudarshan Ji Maharaj"
                    class="aspect-[4/5] w-full object-cover object-top">
            </div>
            <figcaption class="mt-3 text-center">
                <p class="font-semibold text-[#0045B5]">Acharya Shri Sudarshan Ji Maharaj</p>
                <p class="text-sm text-slate-500">Our inspiration</p>
            </figcaption>
        </figure>

        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">Purpose and Inspiration</p>
            <h2 class="mt-2 border-l-4 border-yellow-400 pl-4 text-3xl font-bold text-[#0045B5] md:text-4xl">
                Purpose and Inspiration Behind Establishing the School
            </h2>

            <div class="mt-6 space-y-4 text-base md:text-justify leading-8 text-slate-700">
                <p>
                    The inspiration behind establishing Sudarshan Central School under the guidance of Acharya Sudarshan
                    Foundation was a strong belief that no child should ever be deprived of education because of
                    financial limitations. The vision was to bridge the gap between the desire for quality education and
                    the ability to afford it, especially for middle-class and economically modest families.
                </p>
                <p>
                    We believe that every child deserves an equal opportunity to learn, grow, and achieve their dreams,
                    regardless of their family's financial background. With this purpose, the school was established to
                    provide quality, value-based education in an environment that nurtures knowledge, confidence, and
                    character.
                </p>
            </div>

            <blockquote class="mt-6 border-l-4 border-yellow-400 bg-[#0045B5] px-6 py-5 text-white">
                <i class="fas fa-quote-left text-2xl text-yellow-300"></i>
                <p class="mt-2 text-lg font-medium leading-8">
                    Our mission is simple yet powerful: to make education accessible, empower young minds, and ensure
                    that financial barriers never become a child's barrier to success.
                </p>
            </blockquote>
        </div>
    </div>
</section>
