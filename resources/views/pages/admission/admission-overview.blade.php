{{--
    Admission Process page. Text from the school's website brief (details.md, "2. Admission Process").
    Classes and minimum ages come from App\Models\AdmissionRegistration::CLASSES, the same list the
    online registration form uses. Session: AdmissionRegistration::SESSION.
--}}
@extends('layouts.app')

@php
    use App\Models\AdmissionRegistration as Reg;

    $documents = [
        'Completed admission application form.',
        "Child's birth certificate issued by the competent authority.",
        'Recent passport-size photographs of the child.',
        'Photographs of parents or guardians, if required.',
        'Aadhaar card or other accepted identity proof of the child, where applicable.',
        'Identity and address proof of the parent or guardian.',
        "Previous school's report card or academic record, for students seeking admission to higher classes.",
        'Transfer Certificate (TC), where applicable.',
        "Previous school's bonafide or study certificate, if required.",
        'Category certificate or other supporting documents, if applicable and requested.',
    ];

    $steps = [
        ['fa-phone-volume', 'Enquire', 'Contact the school office or submit an admission enquiry.'],
        ['fa-file-pen', 'Fill the Form', 'Obtain and complete the admission form.'],
        ['fa-folder-open', 'Submit Documents', 'Submit the required documents for verification.'],
        ['fa-comments', 'Interaction', 'Complete any interaction, assessment or other process prescribed for the relevant class.'],
        ['fa-circle-check', 'Confirm Admission', 'Confirm admission after receiving approval from the school and completing the applicable fee formalities.'],
    ];

    $heading = 'text-2xl font-bold text-[#0045B5] md:text-3xl';
    $bar = 'mt-3 block h-1 w-14 rounded-full bg-yellow-400';
@endphp

@section('title', 'Admission Process | Sudarshan Central School, Kankarbagh, Patna')
@section('meta_description', 'Admissions open for Pre-Nursery to Class VIII at Sudarshan Central School, Kankarbagh, Patna. Age eligibility, documents required and admission procedure.')

@section('content')
<x-layout.nav page="Admission Process" banner="/facilities/campus-1.jpg" />

{{-- Intro --}}
<section class="bg-white py-12 md:py-16">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-5">
        <div class="lg:col-span-3">
            <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400/20 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#0045B5]">
                <i class="fas fa-bullhorn text-yellow-500"></i> Admissions Open — Academic Session {{ Reg::SESSION }}
            </span>
            <h1 class="mt-4 text-3xl font-bold text-[#0045B5] md:text-4xl">Admission Process</h1>
            <span class="{{ $bar }}"></span>
            <p class="mt-5 leading-relaxed text-slate-700">
                Sudarshan Central School welcomes applications for admission from <strong>Pre-Nursery to Class VIII</strong>.
            </p>
            <p class="mt-3 leading-relaxed text-slate-700">
                We aim to make the admission process clear and convenient for parents. Families are welcome to contact the
                school office to enquire about available seats, eligibility, documents, fees and the admission procedure.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('online-registration') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-[#0045B5] px-5 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-yellow-400 hover:text-[#0045B5]">
                    <i class="fas fa-user-plus"></i> Register Online
                </a>
                <a href="#open-enquiry"
                    class="inline-flex items-center gap-2 rounded-md border border-[#0045B5] px-5 py-2.5 text-sm font-semibold text-[#0045B5] transition hover:bg-[#0045B5] hover:text-white">
                    <i class="fas fa-circle-question"></i> Admission Enquiry
                </a>
            </div>
        </div>

        <div class="rounded-xl bg-[#0045B5] p-6 text-white shadow-xl lg:col-span-2">
            <p class="text-sm font-semibold uppercase tracking-wider text-yellow-400">At a glance</p>
            <ul class="mt-4 space-y-3 text-sm">
                <li class="flex gap-3"><i class="fas fa-school mt-0.5 w-4 text-yellow-400"></i> CBSE curriculum</li>
                <li class="flex gap-3"><i class="fas fa-layer-group mt-0.5 w-4 text-yellow-400"></i> Pre-Nursery to Class VIII</li>
                <li class="flex gap-3"><i class="fas fa-calendar-check mt-0.5 w-4 text-yellow-400"></i> Session {{ Reg::SESSION }}</li>
                <li class="flex gap-3"><i class="fas fa-location-dot mt-0.5 w-4 text-yellow-400"></i> Chandmari Road, Kankarbagh, Patna – 800020</li>
                <li class="flex gap-3"><i class="fas fa-phone mt-0.5 w-4 text-yellow-400"></i>
                    <span><a href="tel:+919204759402" class="hover:underline">+91 9204759402</a>, <a href="tel:+919204759408" class="hover:underline">+91 9204759408</a></span></li>
                <li class="flex gap-3"><i class="fas fa-envelope mt-0.5 w-4 text-yellow-400"></i>
                    <a href="mailto:principalscskankarbagh@gmail.com" class="break-all hover:underline">principalscskankarbagh@gmail.com</a></li>
            </ul>
        </div>
    </div>
</section>

{{-- Age eligibility + documents --}}
<section class="bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-2">

        <div>
            <h2 class="{{ $heading }}">Age Eligibility</h2>
            <span class="{{ $bar }}"></span>
            <p class="mt-4 text-sm leading-relaxed text-slate-600">
                The following age bands are indicative guidelines for parents. Final eligibility will be determined according
                to the applicable government and CBSE-related requirements, the school's admission policy and the relevant cut-off date.
            </p>

            <div class="mt-5 overflow-hidden rounded-xl bg-white shadow">
                <table class="w-full text-sm">
                    <thead class="bg-[#0045B5] text-left text-white">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Class</th>
                            <th class="px-4 py-3 font-semibold">Indicative minimum age</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_keys(Reg::CLASSES) as $class)
                            <tr class="border-t border-slate-100 even:bg-[#F5F8FD]">
                                <td class="px-4 py-2.5 font-medium text-slate-800">{{ $class }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ Reg::minAgeLabel($class) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-4 flex gap-2 rounded-lg border-l-4 border-yellow-400 bg-white px-4 py-3 text-xs leading-relaxed text-slate-600">
                <i class="fas fa-circle-info mt-0.5 text-[#0045B5]"></i>
                Please confirm the applicable age cut-off date and class-wise eligibility with the school office before applying.
                Admission to a particular class is subject to the prescribed rules and seat availability.
            </p>
        </div>

        <div>
            <h2 class="{{ $heading }}">Documents Required</h2>
            <span class="{{ $bar }}"></span>
            <p class="mt-4 text-sm leading-relaxed text-slate-600">
                Parents are requested to keep the following documents ready, as applicable:
            </p>

            <ol class="mt-5 space-y-2.5">
                @foreach ($documents as $i => $doc)
                    <li class="flex gap-3 rounded-lg bg-white px-4 py-3 text-sm text-slate-700 shadow-sm">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0045B5] text-xs font-semibold text-white">{{ $i + 1 }}</span>
                        <span>{{ $doc }}</span>
                    </li>
                @endforeach
            </ol>

            <p class="mt-4 text-xs leading-relaxed text-slate-500">
                The school may request additional documents depending on the student's class and admission circumstances.
                Parents should confirm the final checklist with the school office. Aadhaar or other identity documentation
                will be handled in accordance with applicable requirements.
            </p>
        </div>
    </div>
</section>

{{-- Procedure --}}
<section class="bg-white py-12 md:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="text-center">
            <h2 class="{{ $heading }}">Admission Procedure</h2>
            <span class="{{ $bar }} mx-auto"></span>
        </div>

        <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($steps as $i => [$icon, $title, $text])
                <li class="relative rounded-xl border border-slate-100 bg-white p-5 text-center shadow transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-yellow-400 px-2.5 py-0.5 text-xs font-bold text-[#0045B5]">Step {{ $i + 1 }}</span>
                    <span class="mx-auto mt-2 flex h-12 w-12 items-center justify-center rounded-full bg-[#0045B5]/10 text-xl text-[#0045B5]"><i class="fas {{ $icon }}"></i></span>
                    <h3 class="mt-3 font-semibold text-[#0045B5]">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                </li>
            @endforeach
        </ol>

        <p class="mt-8 text-center text-sm font-medium text-slate-600">
            Admission is subject to eligibility, document verification and seat availability.
        </p>
    </div>
</section>

{{-- Parent–school partnership + CTA --}}
<section class="bg-[#0045B5] py-12 text-white md:py-14">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 sm:px-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <h2 class="text-2xl font-bold md:text-3xl">Parent–School Partnership</h2>
            <span class="{{ $bar }}"></span>
            <p class="mt-4 leading-relaxed text-white/90">
                We believe that a child's development is strengthened when parents and teachers work together. Regular
                communication, academic updates, parent–teacher meetings and mutual cooperation help us understand each
                child's progress and support their learning needs.
            </p>
            <p class="mt-3 font-medium text-yellow-300">We welcome parents as valued partners in our educational journey.</p>
        </div>
        <div class="flex flex-col gap-3 lg:items-end">
            <a href="{{ route('online-registration') }}"
                class="inline-flex items-center justify-center gap-2 rounded-md bg-yellow-400 px-6 py-3 text-sm font-semibold text-[#0045B5] shadow transition hover:bg-white">
                <i class="fas fa-user-plus"></i> Register Online
            </a>
            <a href="{{ url('contact') }}"
                class="inline-flex items-center justify-center gap-2 rounded-md border border-white/60 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white hover:text-[#0045B5]">
                <i class="fas fa-phone"></i> Contact the School Office
            </a>
        </div>
    </div>
</section>
@endsection
