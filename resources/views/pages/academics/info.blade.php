{{--
    Academics pages: Activity Calendar, Education Policy, Educational Excursions, Fee Structure.
    One template; the text of each page is in resources/data/academics.php (key = page URL).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@extends('layouts.app')

@php
    $page = (include resource_path('data/academics.php'))[$slug];
    $heading = 'text-2xl font-bold text-[#0045B5] md:text-3xl';
    $bar = 'mt-3 block h-1 w-14 rounded-full bg-yellow-400';
@endphp

@section('title', $page['title'] . ' | Sudarshan Central School, Kankarbagh, Patna')
@section('meta_description', \Illuminate\Support\Str::limit($page['intro'][0], 155))

@section('meta')
    <link rel="canonical" href="{{ url($slug) }}" />
@endsection

@section('content')
<x-layout.nav :page="$page['title']" banner="/facilities/campus-1.jpg" />

{{-- Intro --}}
<section class="bg-white py-12 md:py-16">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-5">
        <div class="lg:col-span-3">
            <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400/20 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#0045B5]">
                <i class="fas fa-book text-yellow-500"></i> Academics
            </span>
            <h1 class="mt-4 text-3xl font-bold text-[#0045B5] md:text-4xl">{{ $page['title'] }}</h1>
            <span class="{{ $bar }}"></span>
            @foreach ($page['intro'] as $p)
                <p class="mt-4 leading-relaxed text-slate-700">{{ $p }}</p>
            @endforeach
        </div>

        <div class="rounded-xl bg-[#0045B5] p-6 text-white shadow-xl lg:col-span-2">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400 text-2xl text-[#0045B5]">
                <i class="fas {{ $page['icon'] }}"></i>
            </div>
            <p class="mt-4 text-sm font-semibold uppercase tracking-wider text-yellow-400">Need more details?</p>
            <ul class="mt-3 space-y-3 text-sm">
                <li class="flex gap-3"><i class="fas fa-phone mt-0.5 w-4 text-yellow-400"></i>
                    <span><a href="tel:+919204759402" class="hover:underline">+91 9204759402</a>, <a href="tel:+919204759408" class="hover:underline">+91 9204759408</a></span></li>
                <li class="flex gap-3"><i class="fas fa-envelope mt-0.5 w-4 text-yellow-400"></i>
                    <a href="mailto:principalscskankarbagh@gmail.com" class="break-all hover:underline">principalscskankarbagh@gmail.com</a></li>
                <li class="flex gap-3"><i class="fas fa-location-dot mt-0.5 w-4 text-yellow-400"></i> Chandmari Road, Kankarbagh, Patna – 800020</li>
            </ul>
        </div>
    </div>
</section>

{{-- Table and sections --}}
@if (! empty($page['table']) || ! empty($page['sections']) || ! empty($page['note']))
    <section class="bg-[#F5F8FD] py-12 md:py-16">
        <div class="mx-auto max-w-6xl space-y-10 px-4 sm:px-6">

            @if (! empty($page['table']))
                <div class="overflow-x-auto rounded-xl bg-white shadow">
                    <table class="w-full text-sm">
                        <thead class="bg-[#0045B5] text-left text-white">
                            <tr>
                                @foreach ($page['table']['head'] as $th)
                                    <th class="px-4 py-3 font-semibold">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($page['table']['rows'] as $row)
                                <tr class="border-t border-slate-100 even:bg-[#F5F8FD]">
                                    @foreach ($row as $c => $cell)
                                        <td class="px-4 py-2.5 {{ $c === 0 ? 'font-medium text-slate-800' : 'text-slate-600' }}">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if (! empty($page['sections']))
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($page['sections'] as $section)
                        <div class="rounded-xl bg-white p-6 shadow">
                            <h2 class="{{ $heading }}">{{ $section['heading'] }}</h2>
                            <span class="{{ $bar }}"></span>
                            @foreach ($section['paragraphs'] ?? [] as $p)
                                <p class="mt-4 leading-relaxed text-slate-700">{{ $p }}</p>
                            @endforeach
                            @if (! empty($section['points']))
                                <ul class="mt-4 space-y-2.5">
                                    @foreach ($section['points'] as $point)
                                        <li class="flex gap-3 text-slate-700">
                                            <i class="fas fa-circle-check mt-1 text-yellow-500"></i> <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if (! empty($page['note']))
                <p class="flex gap-2 rounded-lg border-l-4 border-yellow-400 bg-white px-4 py-3 text-sm leading-relaxed text-slate-600">
                    <i class="fas fa-circle-info mt-0.5 text-[#0045B5]"></i> {{ $page['note'] }}
                </p>
            @endif
        </div>
    </section>
@endif
@endsection
