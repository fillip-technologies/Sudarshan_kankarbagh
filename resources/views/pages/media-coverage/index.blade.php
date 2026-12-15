@extends('layouts.app')

@section('title', 'Media Coverage | Sudarshan Central School, Kankarbagh, Patna')
@section('meta_description', 'Media coverage, press releases, and newspaper features of Sudarshan Central School, Kankarbagh, Patna.')

@section('meta')
    <link rel="canonical" href="{{ url('media-coverage') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Media Coverage | Sudarshan Central School" />
    <meta property="og:description" content="Newspaper features, press clippings, and moments of recognition from the media." />
    <meta property="og:url" content="{{ url('media-coverage') }}" />
    <meta property="og:image" content="{{ asset('facilities/campus-1.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    <x-layout.nav page="Media Coverage" banner="/facilities/campus-1.jpg" />
    <x-home.media-coverage :items="$mediaCoverages" :is-page="true" />
@endsection
