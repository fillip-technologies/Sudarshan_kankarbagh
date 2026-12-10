@extends('layouts.app')

@php
    $aboutTitle = 'About Us | Sudarshan Central School, Kankarbagh, Patna';
    $aboutDesc = 'Sudarshan Central School, managed by Acharya Sudarshan Foundation since 1 November 2002, offers quality, value-based CBSE education so that financial barriers never become a child\'s barrier to success.';
    $aboutImage = asset('facilities/campus-1.jpg');
@endphp

@section('title', $aboutTitle)
@section('meta_description', $aboutDesc)

@section('meta')
    <link rel="canonical" href="{{ url('about-school') }}" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $aboutTitle }}" />
    <meta name="twitter:description" content="{{ $aboutDesc }}" />
    <meta name="twitter:url" content="{{ url('about-school') }}" />
    <meta name="twitter:image" content="{{ $aboutImage }}" />

    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $aboutTitle }}" />
    <meta property="og:description" content="{{ $aboutDesc }}" />
    <meta property="og:url" content="{{ url('about-school') }}" />
    <meta property="og:site_name" content="Sudarshan Central School" />
    <meta property="og:image" content="{{ $aboutImage }}" />
    <meta property="og:image:alt" content="Sudarshan Central School campus" />
    <meta property="og:image:type" content="image/jpeg" />
@endsection

@section('content')
    <x-layout.nav page="About" banner="/facilities/campus-1.jpg" />
    <x-about.about />
@endsection
