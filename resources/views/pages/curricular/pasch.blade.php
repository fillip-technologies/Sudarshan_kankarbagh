@extends('layouts.app')

@section('title', 'Sudarshan Central School the Best CBSE School with Smart Classrooms in Patna')
@section('meta_description', 'PASCH and Sudarshan Central School bring world-class education together. Join the Best CBSE schools with smart classrooms in Patna focused on future-ready learning.')

@section('meta')
   <!--Canonical tag:  -->

<link rel="canonical" href="{{ url('') }}/pasch" />

<!--Twitter card -->


<meta name="twitter:title" content="
Sudarshan Central School the Best CBSE School with Smart Classrooms in Patna"/>
    <meta name="twitter:url" content="{{ url('') }}/pasch" />
    <meta name="twitter: description"
        content "PASCH and Sudarshan Central School bring world-class education together. Join the Best CBSE schools with smart classrooms in Patna focused on future-ready learning."/>
    <meta name="twitter:image" content="{{ asset('facilities/campus-1.jpg') }}"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">



<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Sudarshan Central School the Best CBSE School with Smart Classrooms in Patna"/>
<meta property="og:description" content="PASCH and Sudarshan Central School bring world-class education together. Join the Best CBSE schools with smart classrooms in Patna focused on future-ready learning." />
<meta property="og:url" content="{{ url('') }}/pasch" />
<meta property="og:site_name" content="Sudarshan Central School" />
<meta property="og:image" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:secure_url" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:alt" content="Best CBSE schools with smart classrooms in Patna" />
<meta property="og:image:type" content="image/jpeg" />


@endsection

@section('content')

    <x-layout.nav page="PASCH" banner="/image/JPG/About-us-school.png" />
    <x-curricular.pasch />

@endsection
