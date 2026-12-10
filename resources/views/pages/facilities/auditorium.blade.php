@extends('layouts.app')

@section('title', 'Top Ranking School in Patna with a modern Auditorium')
@section('meta_description', 'Enjoy the modern School Auditorium at the Top Ranking School in Patna, perfect for school events, performances, and gatherings with world-class facilities.')

@section('meta')
   <!--Canonical tag:  -->

<link rel="canonical" href="https://www.literavalleyschool.in/auditorium"/>

<!--Twitter card -->

<meta name="twitter:title" content="
Top Ranking School in Patna with a modern Auditorium"/>
    <meta name="twitter:url" content="https://www.literavalleyschool.in/auditorium" />
    <meta name="twitter: description"
        content "Enjoy the modern School Auditorium at the Top Ranking School in Patna, perfect for school events, performances, and gatherings with world-class facilities."/>
    <meta name="twitter:image" content="https://www.literavalleyschool.in/image/Auditorium/1.jpg "/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">


<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Top Ranking School in Patna with a modern Auditorium"/>
<meta property="og:description" content="Enjoy the modern School Auditorium at the Top Ranking School in Patna, perfect for school events, performances, and gatherings with world-class facilities." />
<meta property="og:url" content="https://www.literavalleyschool.in/auditorium" />
<meta property="og:site_name" content="literavalleyschool.in/auditorium" />
<meta property="og:image" content="https://www.literavalleyschool.in/image/Auditorium/1.jpg " />
<meta property="og:image:secure_url" content="https://www.literavalleyschool.in/image/Auditorium/2.jpg " />
<meta property="og:image:alt" content="Top ranking school in Patna Bihar" />
<meta property="og:image:type" content="image/jpeg" />


@endsection

@section('content')

    <x-layout.nav page="Auditorium" banner="/image/JPG/About-us-school.png" />
    <x-facilities.auditorium />
    
@endsection
