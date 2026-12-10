@extends('layouts.app')

@section('title', 'Best School for Overall Development with Clubs & Societies')
@section('meta_description', 'The best school for overall development offers engaging clubs and societies that enhance creativity, leadership, and holistic learning for every student.')

@section('meta')
   <!--Canonical tag:  -->

<link rel="canonical" href="https://www.literavalleyschool.in/clubs-and-societies" />

<!--Twitter card -->


<meta name="twitter:title" content="
Best School for Overall Development with Clubs & Societies"/>
    <meta name="twitter:url" content="https://www.literavalleyschool.in/sports" />
    <meta name="twitter: description"
        content "The best school for overall development offers engaging clubs and societies that enhance creativity, leadership, and holistic learning for every student."/>
    <meta name="twitter:image" content="https://www.literavalleyschool.in/image/Music/m1.jpg"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">

<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Best School for Overall Development with Clubs & Societies"/>
<meta property="og:description" content="The best school for overall development offers engaging clubs and societies that enhance creativity, leadership, and holistic learning for every student." />
<meta property="og:url" content="https://www.literavalleyschool.in/clubs-and-societies" />
<meta property="og:site_name" content="literavalleyschool.in/clubs-and-societies"/>
<meta property="og:image" content="https://www.literavalleyschool.in/image/Music/m1.jpg" />
<meta property="og:image:secure_url" content="https://www.literavalleyschool.in/image/Music/m2.jpg" />
<meta property="og:image:alt" content="Best school for overall development" />
<meta property="og:image:type" content="image/jpeg" />


@endsection

@section('content')

    <x-layout.nav page="Clubs and Societies" banner="/image/JPG/About-us-school.png" />
    <x-curricular.clubs-and-societies />

@endsection
