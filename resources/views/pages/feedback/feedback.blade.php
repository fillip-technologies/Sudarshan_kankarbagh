{{--
    Feedback page. Same field list and layout as the reference form (one column, Submit at the bottom right),
    in our colours: blue #0045B5 panel, white fields, yellow hover. Master Poppins font from layouts.app.
    Posts to route('feedback.store') (FeedbackController@store), saved in the `feedbacks` table,
    listed in Admin > Feedback (/admin/feedback) with Excel export and delete.
--}}
@extends('layouts.app')

@section('title', 'Feedback | Sudarshan Central School, Kankarbagh, Patna')

@section('content')
@php
    use App\Models\Feedback;
    $field = 'w-full rounded-md border border-white/25 bg-white/15 px-4 py-3 text-sm text-white placeholder-white/80 outline-none transition focus:border-yellow-400 focus:bg-white/25';
    $bad = fn ($k) => $errors->has($k) ? 'border-red-300 ring-2 ring-red-300/60' : '';
    $selects = [
        ['you_are', 'Select You Are', Feedback::YOU_ARE],
        ['feedback_type', 'Select Feedback Type', Feedback::TYPES],
        ['satisfaction', 'Select Satisfaction Rating', Feedback::SATISFACTION],
        ['area', 'Select Area of Feedback', Feedback::AREAS],
    ];
@endphp

<x-layout.nav page="Feedback" banner="/facilities/campus-1.jpg" />

<section id="feedback-form" class="w-full scroll-mt-24 bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">

        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">We Value Your Opinion</p>
            <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Feedback</h1>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        @if (session('feedback_success'))
            <div class="mt-8 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i class="fas fa-circle-check text-lg"></i>
                <span>{{ session('feedback_success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-8 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Please check the form:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('feedback.store') }}" method="POST"
            class="mt-8 space-y-5 rounded-xl bg-[#0045B5] p-6 shadow-xl sm:p-8">
            @csrf

            <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" required maxlength="255" class="{{ $field }} {{ $bad('name') }}">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required maxlength="255" class="{{ $field }} {{ $bad('email') }}">
            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Phone" required maxlength="15" inputmode="numeric" class="{{ $field }} {{ $bad('phone') }}">

            @foreach ($selects as [$name, $ph, $options])
                <div class="relative">
                    <select name="{{ $name }}" required class="{{ $field }} {{ $bad($name) }} appearance-none pr-10 [&>option]:text-slate-800">
                        <option value="" disabled @selected(! old($name))>{{ $ph }}</option>
                        @foreach ($options as $opt)
                            <option value="{{ $opt }}" @selected(old($name) === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-white/80"></i>
                </div>
            @endforeach

            <textarea name="suggestions" rows="4" placeholder="Suggestions for Improvement" class="{{ $field }} {{ $bad('suggestions') }}">{{ old('suggestions') }}</textarea>

            <div>
                <p class="mb-2 text-xs text-white/70">Consent for Follow-Up</p>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-white">
                    <input type="checkbox" name="consent_follow_up" value="1" @checked(old('consent_follow_up')) class="h-4 w-4 accent-yellow-400">
                    Consent for Follow-Up
                </label>
            </div>

            <textarea name="comments" rows="4" placeholder="Additional Comments or Questions" class="{{ $field }} {{ $bad('comments') }}">{{ old('comments') }}</textarea>
            <textarea name="message" rows="5" placeholder="If Any Message" class="{{ $field }} {{ $bad('message') }}">{{ old('message') }}</textarea>

            <div>
                <p class="mb-2 text-xs text-white/70">I agree with the information given above</p>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-white">
                    <input type="checkbox" name="agree" value="1" required @checked(old('agree')) class="h-4 w-4 accent-yellow-400">
                    I agree with the information given above
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="rounded-md bg-white px-6 py-2.5 text-sm font-semibold text-[#0045B5] shadow transition hover:bg-yellow-400">
                    Submit
                </button>
            </div>
        </form>
    </div>

    @if (session('feedback_success') || $errors->any())
        <script>document.addEventListener('DOMContentLoaded', () => document.getElementById('feedback-form').scrollIntoView());</script>
    @endif
</section>
@endsection
