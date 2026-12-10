@extends('layouts.app')

@section('title', 'Mission, Vision & Philosophy | Sudarshan Central School, Patna')
@section('meta_description', 'The mission, vision and educational philosophy of Sudarshan Central School, Kankarbagh, Patna: quality education that builds knowledge, discipline, creativity and values.')

@section('meta')
    <link rel="canonical" href="{{ url('mission-vision') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Mission, Vision & Philosophy | Sudarshan Central School" />
    <meta property="og:description" content="Quality education that builds knowledge, discipline, creativity and values." />
    <meta property="og:url" content="{{ url('mission-vision') }}" />
    <meta property="og:image" content="{{ asset('facilities/smart-class.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    <x-layout.nav page="Mission, Vision & Philosophy" banner="/facilities/campus-2.jpg" />
    <x-about.mission-vision-corevalues />
@endsection
