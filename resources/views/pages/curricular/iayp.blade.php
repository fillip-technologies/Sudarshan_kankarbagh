@extends('layouts.app')

@section('title', 'Top CBSE School in Patna, Leading with The IAYP')
@section('meta_description', 'Join the Top CBSE school in Patna, where the International Award for Young People inspires excellence, leadership, and global recognition among young learners.')

@section('meta')
   <!--Canonical tag:  -->

<link rel="canonical" href="{{ url('') }}/iayp" />

<!--Twitter card -->


<meta name="twitter:title" content="
Top CBSE School in Patna, Leading with The IAYP"/>
    <meta name="twitter:url" content="{{ url('') }}/iayp" />
    <meta name="twitter: description"
        content "Join the Top CBSE school in Patna, where the International Award for Young People inspires excellence, leadership, and global recognition among young learners."/>
    <meta name="twitter:image" content="{{ asset('facilities/campus-1.jpg') }}"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">

<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Top CBSE School in Patna, Leading with The IAYP"/>
<meta property="og:description" content="Join the Top CBSE school in Patna, where the International Award for Young People inspires excellence, leadership, and global recognition among young learners." />
<meta property="og:url" content="{{ url('') }}/iayp" />
<meta property="og:site_name" content="Sudarshan Central School" />
<meta property="og:image" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:secure_url" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:alt" content="Best school for overall development" />
<meta property="og:image:type" content="image/jpeg" />




@endsection

@section('content')

    <x-layout.nav page="IAYP" banner="/image/JPG/About-us-school.png" />
    <x-curricular.iayp />

@endsection
