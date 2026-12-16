@extends('layouts.app')

@php
    $leaders = include resource_path('data/leaders.php');
    $leader = $leaders['managing-trustee'];
    $others = array_filter($leaders, fn ($k) => $k !== 'managing-trustee', ARRAY_FILTER_USE_KEY);
    $trustees = include resource_path('data/trustees.php');
@endphp

@section('title', $leader['label'] . ' | ' . $leader['name'] . ' | Sudarshan Central School, Kankarbagh, Patna')
@section('meta_description', $leader['name'] . ', ' . $leader['role'] . ': ' . \Illuminate\Support\Str::limit($leader['paragraphs'][0], 120))

@section('content')
    <x-layout.nav :page="$leader['label']" banner="/facilities/campus-1.jpg" />
    <x-about.leader-message key="managing-trustee" :show-others="false" />

    {{-- Messages from the other Trustees (2 cards per row, left image + right message) --}}
    <section class="w-full border-t border-slate-200 bg-[#F5F8FD] py-14 md:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mb-10 md:mb-12">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">Acharya Sudarshan Foundation</p>
                <h2 class="mt-2 border-l-4 border-yellow-400 pl-4 text-3xl font-bold leading-tight text-[#0045B5] md:text-4xl">
                    Messages from the Trustees
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                @foreach ($trustees as $trustee)
                    <article class="grid items-start gap-6 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80 sm:grid-cols-[11rem_1fr] sm:p-6 xl:grid-cols-[12.5rem_1fr] xl:gap-7">
                        {{-- Left: Image --}}
                        <div class="relative mx-auto w-full max-w-[13rem] sm:mx-0 sm:max-w-none">
                            <span class="absolute -bottom-2 -right-2 h-full w-full bg-[#0045B5]"></span>
                            <span class="absolute -left-2 -top-2 h-12 w-12 bg-yellow-400"></span>
                            <img src="{{ asset($trustee['photo']) }}" alt="{{ $trustee['name'] }}" loading="lazy"
                                style="object-position: {{ $trustee['focus'] }}"
                                class="relative aspect-square w-full object-cover shadow-md">
                        </div>

                        {{-- Right: Paragraph message --}}
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-yellow-500">{{ $trustee['role'] }}</p>
                            <h3 class="mt-1.5 border-l-4 border-yellow-400 pl-3 text-xl font-bold leading-tight text-[#0045B5]">
                                {{ $trustee['name'] }}
                            </h3>

                            <div class="mt-4 space-y-3 text-sm leading-6 text-slate-700 xl:text-[15px] xl:leading-relaxed">
                                @foreach ($trustee['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="mt-5 flex items-center gap-3">
                                <span class="h-0.5 w-8 rounded-full bg-yellow-400"></span>
                                <p class="text-sm font-semibold text-[#0045B5]">
                                    {{ $trustee['name'] }}
                                    <span class="font-normal text-slate-500">— Trustee</span>
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Links to other leadership messages --}}
            <div class="mt-12 grid gap-4 md:grid-cols-3">
                @foreach ($others as $other)
                    <a href="{{ url($other['slug']) }}"
                        class="group flex items-center gap-4 rounded-xl bg-white p-4 ring-1 ring-slate-200 transition hover:bg-[#0045B5]">
                        <img src="{{ asset($other['photo']) }}" alt="{{ $other['name'] }}" style="object-position: {{ $other['focus'] }}"
                            class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-yellow-400">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold uppercase tracking-wider text-yellow-500">Also read</p>
                            <p class="truncate font-semibold text-[#0045B5] group-hover:text-white">{{ $other['label'] }}</p>
                            <p class="truncate text-sm text-slate-500 group-hover:text-blue-100">{{ $other['name'] }}</p>
                        </div>
                        <i class="fas fa-arrow-right text-[#0045B5] group-hover:text-yellow-300"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
