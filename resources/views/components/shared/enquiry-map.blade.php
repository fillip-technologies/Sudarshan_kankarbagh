{{--
    "Get in Touch" section: enquiry form on the left, school map on the right.
    Used on the homepage (after Gallery Highlights) and on the Contact page.

    The form is the site's existing dynamic Admission Enquiry form:
    it posts to route('enquery.store') (FormController@storeData), is saved in the `enenquiries` table,
    and shows in Admin > Enquiry Forms (/list/enquiry), with Excel export and delete.
    form_source=inline tells this form (not the pop-up) to show the errors and old values after a failed submit.
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@props(['title' => 'Get in Touch', 'kicker' => 'Admission Enquiry'])

@php
    $address = 'Sudarshan Central School, Chandmari Road, Kankarbagh, Patna-20, Bihar';
    $mapSrc = 'https://maps.google.com/maps?q=' . urlencode('Sudarshan Central School, Chandmari Road, Kankarbagh, Patna') . '&z=15&output=embed';
    $mine = old('form_source') === 'inline';           // errors / old values belong to this form
    $val = fn ($k) => $mine ? old($k) : '';
    $classes = ['Pre-Nursery', 'Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
    $input = 'w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-[#0045B5] focus:bg-white focus:ring-4 focus:ring-[#0045B5]/15';
    $icon = 'pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400';
    $fields = [
        ['student_name', 'text', 'Student Name*', 'fa-user-graduate'],
        ['mobile_number', 'tel', 'Mobile Number*', 'fa-phone'],
        ['father_name', 'text', "Father's Name*", 'fa-user'],
        ['mother_name', 'text', "Mother's Name*", 'fa-user'],
    ];
@endphp

<section id="enquiry" class="w-full scroll-mt-24 bg-white py-14 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">

        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">{{ $kicker }}</p>
            <h2 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">{{ $title }}</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
            <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                Have a question about admissions or school life? Send us your details and our team will call you back.
            </p>
        </div>

        <div class="mt-10 grid overflow-hidden rounded-2xl shadow-xl ring-1 ring-slate-200 lg:grid-cols-2">

            {{-- Left: form --}}
            <div class="bg-white p-6 sm:p-8">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#0045B5] text-yellow-400">
                        <i class="fas fa-paper-plane"></i>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold text-[#0045B5]">Send an Enquiry</h3>
                        <p class="text-xs text-slate-500">Fields marked * are required</p>
                    </div>
                </div>

                @if ($mine && $errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-semibold">Please check the form:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('enquery.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="form_source" value="inline">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($fields as [$name, $type, $ph, $fa])
                            <div class="relative">
                                <i class="fas {{ $fa }} {{ $icon }}"></i>
                                <input type="{{ $type }}" name="{{ $name }}" value="{{ $val($name) }}" placeholder="{{ $ph }}" required
                                    @if ($type === 'tel') inputmode="numeric" maxlength="15" @else maxlength="255" @endif
                                    class="{{ $input }} {{ $mine && $errors->has($name) ? 'border-red-400' : '' }}">
                            </div>
                        @endforeach

                        <div class="relative">
                            <i class="fas fa-book-open {{ $icon }}"></i>
                            <select name="class" required class="{{ $input }} appearance-none {{ $mine && $errors->has('class') ? 'border-red-400' : '' }}">
                                <option value="" disabled @selected(! $val('class'))>Class Applying For*</option>
                                @foreach ($classes as $cls)
                                    <option value="{{ $cls }}" @selected($val('class') === $cls)>{{ $cls }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                        </div>

                        <div class="relative">
                            <i class="fas fa-location-dot {{ $icon }}"></i>
                            <input type="text" name="current_location" value="{{ $val('current_location') }}" placeholder="Current Location*" required maxlength="255"
                                class="{{ $input }} {{ $mine && $errors->has('current_location') ? 'border-red-400' : '' }}">
                        </div>
                    </div>

                    <div class="relative">
                        <i class="fas fa-comment-dots pointer-events-none absolute left-3.5 top-3.5 text-sm text-slate-400"></i>
                        <textarea name="message" rows="4" placeholder="Your Message*" required
                            class="{{ $input }} resize-none {{ $mine && $errors->has('message') ? 'border-red-400' : '' }}">{{ $val('message') }}</textarea>
                    </div>

                    <button type="submit"
                        class="group inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#0045B5] px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white shadow-md transition hover:bg-yellow-400 hover:text-[#0045B5]">
                        Submit Enquiry
                        <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </button>

                    <p class="flex items-center justify-center gap-2 text-xs text-slate-400">
                        <i class="fas fa-lock"></i> We respect your privacy. Your details will not be shared.
                    </p>
                </form>
            </div>

            {{-- Right: map + address --}}
            <div class="relative min-h-[380px] bg-slate-100">
                <iframe src="{{ $mapSrc }}" title="Map: Sudarshan Central School, Kankarbagh, Patna"
                    class="absolute inset-0 h-full w-full" style="border:0" loading="lazy" allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"></iframe>

                <div class="absolute inset-x-3 bottom-3 rounded-xl bg-[#0045B5] p-4 text-white shadow-xl sm:inset-x-5 sm:bottom-5">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-[#0045B5]">
                            <i class="fas fa-location-dot"></i>
                        </span>
                        <div class="min-w-0 text-sm">
                            <p class="font-semibold">{{ $address }}.</p>
                            <p class="mt-1 text-white/85">
                                <a href="tel:+919204759402" class="hover:text-yellow-300">+91 9204759402</a>,
                                <a href="tel:+919204759408" class="hover:text-yellow-300">+91 9204759408</a>
                            </p>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener"
                                class="mt-2 inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-yellow-300 hover:text-white">
                                Get Directions <i class="fas fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($mine && $errors->any())
        <script>document.addEventListener('DOMContentLoaded', () => document.getElementById('enquiry').scrollIntoView());</script>
    @endif
</section>
