@extends('layouts.app')

@section('title', 'Litera Times')

@section('content')

    <x-layout.nav page="Litera Times" banner="/image/JPG/About-us-school.png" />
    <x-top-nav.litera-times :magazine="$magazines" :years="$years" />

@endsection
