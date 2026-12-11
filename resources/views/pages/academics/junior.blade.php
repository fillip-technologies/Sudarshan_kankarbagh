@extends('layouts.app')

@section('title', 'Best School in Patna for Inspiring Growth Through PPSP')
@section('meta_description', 'Choose the Best School in Patna for a vibrant Pre-Primary School Program that builds confidence, creativity, and a strong learning foundation for your child.')

@section('meta')
    <!--Canonical tag:  -->

<link rel="canonical" href="{{ url('') }}/junior" />

<!--Twitter card -->


<meta name="twitter:title" content="
Best School in Patna for Inspiring Growth Through PPSP"/>
    <meta name="twitter:url" content="{{ url('') }}/junior"/>
    <meta name="twitter: description"
        content "Choose the Best School in Patna for a vibrant Pre-Primary School Program that builds confidence, creativity, and a strong learning foundation for your child"/>
    <meta name="twitter:image" content="{{ asset('facilities/campus-1.jpg') }}"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">

<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Best School in Patna for Inspiring Growth Through PPSP"/>
<meta property="og:description" content="Choose the Best School in Patna for a vibrant Pre-Primary School Program that builds confidence, creativity, and a strong learning foundation for your child" />
<meta property="og:url" content="{{ url('') }}/junior " />
<meta property="og:site_name" content="Sudarshan Central School" />
<meta property="og:image" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:secure_url" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:alt" content="Top CBSE school in Patna" />
<meta property="og:image:type" content="image/jpeg" />
 


@endsection

@section('content')

    <x-layout.nav page="PPSP (Nursery to Senior KG)" banner="/image/JPG/About-us-school.png" />
    <x-academics.junior />

@endsection
