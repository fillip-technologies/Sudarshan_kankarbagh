@include('shared.menu')

<x-layout.header :utility="true" />

 <style>
     [x-cloak] {
         display: none !important;
     }
 </style>

{{-- Alpine is already loaded once in layouts/app.blade.php; a second copy here made components start twice --}}



 <!-- Hero Section with Image Carousel -->
@props(['sliders'])
{{-- The slides are drawn by Alpine (after its script loads); this tells the browser to start loading the first one at once --}}
@if ($sliders->count())
    <link rel="preload" as="image" href="{{ asset($sliders->first()->slider_img) }}" fetchpriority="high">
@endif
<section
    x-data="{
        activeSlide: 0,
        slides: {{ $sliders->map(fn($s) => [
            'image' => asset($s->slider_img),
            'heading' => $s->title,
            'subheading' => $s->description
        ])->toJson() }},

        startCarousel() {
            setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 5000);
        },

        // Laptop/desktop (lg+): the hero fills the first screen exactly (screen height minus the real header height),
        // so the next section no longer peeks in at the bottom (2026-12-11). Phones/tablets keep the class height below.
        fitHeight() {
            const set = () => {
                const header = document.querySelector('header');
                this.$el.style.height = (window.innerWidth >= 1024 && header)
                    ? Math.max(440, window.innerHeight - header.getBoundingClientRect().height) + 'px'
                    : '';
            };
            set();
            window.addEventListener('resize', set);
        }
    }"
    x-init="startCarousel(); fitHeight()"
    class="relative w-full h-[calc(100vh-11rem)] min-h-[440px] overflow-hidden">

     <!-- Carousel Images -->
     <template x-for="(slide, index) in slides" :key="index">
         <div x-show="activeSlide === index" x-transition:enter="transition-opacity duration-1000"
             x-transition:enter-start="opacity-60" x-transition:enter-end="opacity-100"
             class="absolute top-0 left-0 w-full h-full z-0">
             <img :src="slide.image" :alt="slide.heading" :fetchpriority="index === 0 ? 'high' : 'low'" decoding="async" class="w-full h-full object-cover">
         </div>
     </template>

     <!-- Dots / Controls -->
     <div class="absolute bottom-16 left-1/2 transform -translate-x-1/2 z-10 md:flex space-x-3 hidden">
         <template x-for="(slide, index) in slides" :key="index">
             <button @click="activeSlide = index" :class="activeSlide === index ? 'bg-white' : 'bg-white/50'"
                 class="w-3 h-3 rounded-full transition-all duration-300"></button>
         </template>
     </div>

     <!-- Dynamic Hero Text -->
     {{-- <div
         class="w-full absolute z-20 top-[65%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center bg-black/20 px-4 py-2">
         <h1 x-text="slides[activeSlide].heading"
             class="text-4xl text-yellow-300 whitespace-nowrap uppercase leading-relaxed font-serif">
         </h1>
         <p x-text="slides[activeSlide].subheading" class="text-white text-xl sm:text-2xl font-light font-serif">
         </p>
     </div> --}}

     <div
         class="w-full absolute z-20 top-[60%] sm:top-[65%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center bg-black/30 px-3 sm:px-4 py-2">
         <h1 x-text="slides[activeSlide].heading"
             class="text-lg sm:text-4xl text-yellow-300 uppercase leading-snug sm:leading-relaxed font-serif px-2">
         </h1>
         <p x-text="slides[activeSlide].subheading"
             class="text-sm sm:text-xl text-white font-light font-serif mt-1 sm:mt-2 px-2">
         </p>
     </div>



 </section>

 <!-- Announcement Bar -->
 <!--<div class="absolute bottom-0 w-full bg-yellow-300 text-[#0045B5] font-medium py-2 overflow-hidden flex items-center">-->
 <!--    <div class="flex animate-marquee gap-12 font-serif">-->
 <!--        <span class="inline-block whitespace-nowrap before:content-['•'] before:mr-2 before:text-xl">Admission Open-->
 <!--            for-->
 <!--            2025-26 – Apply Now!</span>-->
 <!--        <span class="inline-block whitespace-nowrap before:content-['•'] before:mr-2 before:text-xl">Congratulations-->
 <!--            to-->
 <!--            all ICSE Toppers!</span>-->
 <!--        <span class="inline-block whitespace-nowrap before:content-['•'] before:mr-2 before:text-xl">100% Results-->
 <!--            in-->
 <!--            Class X Board Exams!</span>-->
 <!--        <span class="inline-block whitespace-nowrap before:content-['•'] before:mr-2 before:text-xl">Contact:-->
 <!--            +91-9876543210 for Admission Queries</span>-->
 <!--    </div>-->
 <!--</div>-->

 <!-- Announcement Bar -->

 <!-- <div
     class="absolute bottom-0 w-full bg-yellow-300 text-[#0045B5] font-medium py-1 sm:py-2 overflow-hidden flex items-center">
     <div class="flex animate-marquee gap-8 sm:gap-12 font-serif text-xs sm:text-base">

         <span
             class="inline-block whitespace-nowrap before:content-['•'] before:mr-1 sm:before:mr-2 before:text-lg sm:before:text-xl">Admission
             Open for 2025-26 – Apply Now!</span>
         <span
             class="inline-block whitespace-nowrap before:content-['•'] before:mr-1 sm:before:mr-2 before:text-lg sm:before:text-xl">Congratulations
             to all ICSE Toppers!</span>
         <span
             class="inline-block whitespace-nowrap before:content-['•'] before:mr-1 sm:before:mr-2 before:text-lg sm:before:text-xl">100%
             Results in Class X Board Exams!</span>
         <span
             class="inline-block whitespace-nowrap before:content-['•'] before:mr-1 sm:before:mr-2 before:text-lg sm:before:text-xl">Contact:
             +91-9876543210 for Admission Queries</span>
     </div>
 </div> -->
@props(['hnews'])
@if($hnews->count())
<div class="absolute bottom-0 w-full bg-yellow-300 text-[#0045B5] font-medium py-1 sm:py-2 overflow-hidden flex items-center">
  <div class="flex animate-marquee gap-8 sm:gap-12 font-serif text-xs sm:text-base">
    @foreach($hnews as $notice)
      <span class="inline-block whitespace-nowrap flex items-center">
        <span class="mr-2 text-lg sm:text-xl" aria-hidden="true">•</span>

        @if($notice->link)
          <a href="{{ $notice->link }}" target="_blank" class="hover:underline">
            {!! $notice->notice !!}
          </a>
        @else
          {!! $notice->notice !!}
        @endif
      </span>
    @endforeach
  </div>
</div>
@endif

<style>
@keyframes marquee {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
.animate-marquee {
  animation: marquee 60s linear infinite;
  /* removed animation-delay so it starts immediately */
}
</style>
