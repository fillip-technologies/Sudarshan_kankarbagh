@extends('layouts.app')

@section('title', 'Sudarshan Central School')
@section('meta_description', 'Welcome to Sudarshan Central School, the Best School in Patna, where innovation meets education. Experience top learning, modern facilities & all-round excellence.')

@section('meta')
    <!--Canonical tag-->
    <link rel="canonical" href="{{ url('/') }}" />

    <!--Twitter card-->
    <meta name="twitter:title" content="Sudarshan Central School" />
    <meta name="twitter:url" content="{{ url('/') }}" />
    <meta name="twitter:description"
        content="Welcome to Sudarshan Central School, the Best School in Patna, where innovation meets education. Experience top learning, modern facilities & all-round excellence." />
    <meta name="twitter:image"
        content="{{ asset('facilities/campus-1.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />



    <!--Og Image-->
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Sudarshan Central School" />
    <meta property="og:description"
        content="Welcome to Sudarshan Central School, the Best School in Patna, where innovation meets education. Experience top learning, modern facilities & all-round excellence." />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:site_name" content="Sudarshan Central School" />
    <meta property="og:image"
        content="{{ asset('facilities/campus-1.jpg') }}" />
    <meta property="og:image:secure_url"
        content="{{ asset('facilities/campus-2.jpg') }}" />
    <meta property="og:image:alt" content="Best School in Patna" />
    <meta property="og:image:type" content="image/jpeg" />
@endsection


@section('content')
    <x-home.slider :sliders="$sliders" :hnews="$hnews" />
    <x-home.founders />
    <x-home.notice-board :notices="$vnews" />
    <x-home.founder-message />
    <x-home.trustees />
    <x-home.authority />
    {{-- Hidden for now (old "Learning Begins With Us" About section). Remove the comment marks to show it again. --}}
    <x-home.facilities />
    <x-home.insights />
    <x-home.mission-vision />
    <x-home.awards />
    {{-- Hidden on request (2026-12-10): old numbers strip (18+ years, 3000+ students...) and "Our School Information" (another school's photo and campus figures). Remove the comment to show again. --}}
    {{-- <x-home.stat-section /> --}}
    {{-- <x-home.campus-information /> --}}
    {{-- Hidden on request (2026-12-10): famous quotes strip (Malcolm X, Aristotle...). Remove the comment to show again. --}}
    {{-- <x-home.quote /> --}}
    {{-- Hidden on request (2026-12-10): "O'Quinn Schools" events slider (empty images), "Global Learning With Germany" and the partner logos strip (Goethe, Torrins...). Remove the comment to show again. --}}
    {{-- <x-home.highlights :schoolevent="$schoolevent" /> --}}
    {{-- Hidden on request (2026-12-10): alumni section "See Yourself Here" (empty). Remove the comment to show again. --}}
    {{-- <x-home.students-testimonials :alumni="$alumni" /> --}}
    {{-- <x-home.germany /> --}}
    <x-home.media-coverage :items="$mediaCoverages" :has-more="$hasMoreMedia" :stats="$mediaStats ?? []" />
    <x-home.news-event :galleries="$galleries" />

    {{-- Get in Touch: enquiry form (Admin > Enquiry Forms) + map. Same component as the Contact page. --}}
    <x-shared.enquiry-map />
    {{-- <x-home.partners /> --}}
@endsection
