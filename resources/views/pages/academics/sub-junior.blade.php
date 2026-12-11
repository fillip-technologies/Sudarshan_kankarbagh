@extends('layouts.app')

@section('title', 'Best English Medium CBSE School in Patna for  PSP & MSP')
@section('meta_description', 'Join PSP (Classes 1–5) & MSP (Classes 6–8) at a reputed English medium CBSE school in Patna that nurtures young minds with innovation, discipline, and values.')


@section('meta')
    <!--Canonical tag:  -->

<link rel="canonical" href="{{ url('') }}/sub-junior" />

<!--Twitter card -->


<meta name="twitter:title" content="
Best English Medium CBSE School in Patna for  PSP & MSP"/>
    <meta name="twitter:url" content="{{ url('') }}/sub-junior" />
   <meta name="twitter: description"
        content "Join PSP (Classes 1–5) & MSP (Classes 6–8) at a reputed English medium CBSE school in Patna that nurtures young minds with innovation, discipline, and values."/>
    <meta name="twitter:image" content="{{ asset('facilities/campus-1.jpg') }}"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">

<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Best English Medium CBSE School in Patna for  PSP & MSP"/>
<meta property="og:description" content="Join PSP (Classes 1–5) & MSP (Classes 6–8) at a reputed English medium CBSE school in Patna that nurtures young minds with innovation, discipline, and values." />
<meta property="og:url" content="{{ url('') }}/sub-junior "/>
<meta property="og:site_name" content="Sudarshan Central School"/>
<meta property="og:image" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:secure_url" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:alt" content="English medium CBSE school in Patna" />
<meta property="og:image:type" content="image/jpeg" />



@endsection


@section('content')

    <x-layout.nav page="PSP (Classes 1-5) & MSP (Classes 6-8)" banner="/image/JPG/About-us-school.png" />
    <x-academics.sub-junior />

@endsection
