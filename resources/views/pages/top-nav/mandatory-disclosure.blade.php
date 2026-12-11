@extends('layouts.app')

@section('title', ' Public Disclosure Insights of Top CBSE School in Patna')
@section('meta_description', 'Get complete details of Mandatory Public Disclosure at the Top CBSE School in Patna, promoting transparency and trust for your child’s education.')

@section('meta')
   <!--Canonical tag:  -->

<link rel="canonical" href="{{ url('') }}/mandatory-disclosure" />

<!--Twitter card -->

<meta name="twitter:title" content="
Public Disclosure Insights of Top CBSE School in Patna"/>
    <meta name="twitter:url" content="{{ url('') }}/mandatory-disclosure" />
    <meta name="twitter: description"
        content "Get complete details of Mandatory Public Disclosure at the Top CBSE School in Patna, promoting transparency and trust for your child’s education."/>
    <meta name="twitter:image" content="{{ asset('facilities/campus-1.jpg') }}"/>
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="stylesheet" href="./assets/css/style.css">


<!--Og Image-->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Public Disclosure Insights of Top CBSE School in Patna"/>
<meta property="og:description" content="Get complete details of Mandatory Public Disclosure at the Top CBSE School in Patna, promoting transparency and trust for your child’s education." />
<meta property="og:url" content="{{ url('') }}/mandatory-disclosure" />
<meta property="og:site_name" content="Sudarshan Central School" />
<meta property="og:image" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:secure_url" content="{{ asset('facilities/campus-1.jpg') }}" />
<meta property="og:image:alt" content="Top CBSE school in Patna" />
<meta property="og:image:type" content="image/jpeg" />









@endsection

@section('content')

    <x-layout.nav page="Mandatory Public Disclosure" banner="/image/JPG/About-us-school.png" />
    <x-top-nav.mandatory-disclosure />

@endsection
