@extends('layouts.app')

@section('title', 'Our Team')

@section('content')

    <x-layout.nav page="Our Team" banner="/image/JPG/About-us-school.png" />
    <x-about.our-team :departments="$departments" />

@endsection

