@extends('layouts.app')

@section('title', 'Learn & Swim at the Best School in Patna with Swimming Pool')
@section('meta_description', 'Enroll in the best school in Patna with swimming pool, where children excel academically and enjoy world-class recreational opportunities.')

@section('meta')
  <!--Canonical tag:  -->

<link rel="canonical" href="https://www.literavalleyschool.in/swimming-pool" />

<!--Twitter card -->

<meta name="twitter:title" content="
Learn & Swim at the Best School in Patna with Swimming Pool"/>
    <meta name="twitter:url" content="https://www.literavalleyschool.in/swimming-pool"/>
    <meta name="twitter: description"
        content "Enroll in the best school in Patna with swimming pool, where children excel academically and enjoy world-class recreational opportunities."/>
    <meta name="twitter:image" content="https://www.literavalleyschool.in/image/Swimming%20Pool/1.jpg"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">


<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Learn & Swim at the Best School in Patna with Swimming Pool"/>
<meta property="og:description" content="Enroll in the best school in Patna with swimming pool, where children excel academically and enjoy world-class recreational opportunities." />
<meta property="og:url" content="https://www.literavalleyschool.in/swimming-pool" />
<meta property="og:site_name" content="literavalleyschool.in/music-dance" />
<meta property="og:image" content="https://www.literavalleyschool.in/image/Swimming%20Pool/1.jpg " />
<meta property="og:image:secure_url" content="https://www.literavalleyschool.in/image/Swimming%20Pool/1.jpg " />
<meta property="og:image:alt" content="Best school in Patna with swimming pool" />
<meta property="og:image:type" content="image/jpeg" />


@endsection

@section('content')

    <x-layout.nav page="Swimming Pool" banner="/image/JPG/About-us-school.png" />
    <x-facilities.swimming-pool />

@endsection
