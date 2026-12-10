@extends('layouts.app')

@section('title', 'Inspiring House System at Top Ranking School in Patna')
@section('meta_description', 'Learn how the innovative House System at the top ranking school in Patna boosts student engagement, teamwork, and leadership for all-around development.')


@section('meta')
   
   <!--Canonical tag:  -->

<link rel="canonical" href="https://www.literavalleyschool.in/house-system" />

<!--Twitter card -->


<meta name="twitter:title" content="
Inspiring House System at Top Ranking School in Patna"/>
    <meta name="twitter:url" content="https://www.literavalleyschool.in/house-system" />
    <meta name="twitter: description"
        content "Learn how the innovative House System at the top ranking school in Patna boosts student engagement, teamwork, and leadership for all-around development."/>
    <meta name="twitter:image" content="https://www.literavalleyschool.in/image/Houses/1.jpg"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">


<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Inspiring House System at Top Ranking School in Patna"/>
<meta property="og:description" content="Learn how the innovative House System at the top ranking school in Patna boosts student engagement, teamwork, and leadership for all-around development." />
<meta property="og:url" content="https://www.literavalleyschool.in/house-system" />
<meta property="og:site_name" content="literavalleyschool.in/house-system" />
<meta property="og:image" content="https://www.literavalleyschool.in/image/Houses/1.jpg" />
<meta property="og:image:secure_url" content="https://www.literavalleyschool.in/image/Houses/3.jpg" />
<meta property="og:image:alt" content="Top ranking school in Patna" />
<meta property="og:image:type" content="image/jpeg" />

@endsection

@section('content')

    <x-layout.nav page="House System" banner="/image/JPG/About-us-school.png" />
    <x-curricular.house-system />

@endsection
