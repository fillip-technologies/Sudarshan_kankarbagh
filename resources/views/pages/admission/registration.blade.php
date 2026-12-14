{{--
    Online Admission Registration. Posts to route('online-registration.store') (AdmissionController@store),
    saved in the `admission_registrations` table, listed in Admin > Admission Registrations (/admin/admissions).
    Class list + minimum ages: App\Models\AdmissionRegistration::CLASSES (same list as the Admission Process page).
--}}
@extends('layouts.app')

@php
    use App\Models\AdmissionRegistration as Reg;

    $input = 'w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#0045B5] focus:ring-2 focus:ring-[#0045B5]/20';
    $bad = fn ($k) => $errors->has($k) ? '!border-red-400 ring-2 ring-red-200' : '';
    $label = 'mb-1.5 block text-sm font-medium text-slate-700';
    $req = '<span class="text-red-500">*</span>';
    $card = 'rounded-xl bg-white p-5 shadow sm:p-6';
    $cardTitle = 'mb-5 flex items-center gap-3 border-b border-slate-100 pb-3 text-lg font-semibold text-[#0045B5]';
    $num = 'flex h-7 w-7 items-center justify-center rounded-full bg-[#0045B5] text-xs font-bold text-white';
    $err = fn ($k) => $errors->first($k);
@endphp

@section('title', 'Online Admission Registration | Sudarshan Central School, Kankarbagh, Patna')
@section('meta_description', 'Register online for admission to Sudarshan Central School, Kankarbagh, Patna. Pre-Nursery to Class VIII, session ' . Reg::SESSION . '.')

@section('content')
<x-layout.nav page="Online Registration" banner="/facilities/campus-1.jpg" />

<section id="registration" class="scroll-mt-24 bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">

        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">Admissions Open — Session {{ Reg::SESSION }}</p>
            <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Online Admission Registration</h1>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
            <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-slate-600">
                Fill in the details below to register your child for admission (Pre-Nursery to Class VIII).
                The school office will contact you for the next steps. Please read the
                <a href="{{ route('admission-overview') }}" class="font-semibold text-[#0045B5] hover:underline">Admission Process</a>
                before applying.
            </p>
        </div>

        @if (session('reg_success'))
            <div class="mt-8 rounded-xl border border-green-200 bg-green-50 p-6 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-500 text-2xl text-white"><i class="fas fa-check"></i></span>
                <h2 class="mt-3 text-xl font-semibold text-green-800">Registration submitted</h2>
                <p class="mt-2 text-sm text-green-700">
                    Thank you. The registration for <strong>{{ session('reg_name') }}</strong> has been received.
                </p>
                <p class="mt-3 text-sm text-green-800">Your registration number:</p>
                <p class="mt-1 inline-block rounded-md border border-green-300 bg-white px-4 py-2 font-mono text-lg font-bold tracking-wide text-[#0045B5]">{{ session('reg_success') }}</p>
                <p class="mt-3 text-xs text-green-700">Please keep this number for future reference. The school office will contact you on the mobile number you gave.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <button type="button" onclick="window.print()" class="rounded-md border border-[#0045B5] px-4 py-2 text-sm font-semibold text-[#0045B5] hover:bg-[#0045B5] hover:text-white"><i class="fas fa-print mr-1"></i> Print</button>
                    <a href="{{ route('home') }}" class="rounded-md bg-[#0045B5] px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-400 hover:text-[#0045B5]">Back to Home</a>
                </div>
            </div>
        @else

        @if ($errors->any())
            <div class="mt-8 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold"><i class="fas fa-triangle-exclamation mr-1"></i> Please check the form:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('online-registration.store') }}" method="POST" class="mt-8 space-y-6" novalidate>
            @csrf

            {{-- 1. Class --}}
            <div class="{{ $card }}">
                <h2 class="{{ $cardTitle }}"><span class="{{ $num }}">1</span> Admission Details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="{{ $label }}">Academic Session</label>
                        <input type="text" value="{{ Reg::SESSION }}" readonly class="{{ $input }} cursor-not-allowed bg-slate-100 text-slate-500">
                    </div>
                    <div>
                        <label for="class_applied" class="{{ $label }}">Class Applying For {!! $req !!}</label>
                        <select id="class_applied" name="class_applied" required class="{{ $input }} {{ $bad('class_applied') }}">
                            <option value="" disabled @selected(! old('class_applied'))>Select class</option>
                            @foreach (Reg::CLASSES as $class => $months)
                                <option value="{{ $class }}" data-min="{{ $months }}" @selected(old('class_applied') === $class)>{{ $class }}</option>
                            @endforeach
                        </select>
                        @if ($err('class_applied'))<p class="mt-1 text-xs text-red-600">{{ $err('class_applied') }}</p>@endif
                    </div>
                </div>
            </div>

            {{-- 2. Student --}}
            <div class="{{ $card }}">
                <h2 class="{{ $cardTitle }}"><span class="{{ $num }}">2</span> Student Details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="student_name" class="{{ $label }}">Student's Full Name {!! $req !!}</label>
                        <input id="student_name" type="text" name="student_name" value="{{ old('student_name') }}" required maxlength="255" placeholder="As on birth certificate" class="{{ $input }} {{ $bad('student_name') }}">
                        @if ($err('student_name'))<p class="mt-1 text-xs text-red-600">{{ $err('student_name') }}</p>@endif
                    </div>
                    <div>
                        <label for="dob" class="{{ $label }}">Date of Birth {!! $req !!}</label>
                        <input id="dob" type="date" name="dob" value="{{ old('dob') }}" required max="{{ now()->subDay()->toDateString() }}" class="{{ $input }} {{ $bad('dob') }}">
                        @if ($err('dob'))<p class="mt-1 text-xs text-red-600">{{ $err('dob') }}</p>@endif
                        <p id="ageHint" class="mt-1.5 hidden text-xs"></p>
                    </div>
                    <div>
                        <span class="{{ $label }}">Gender {!! $req !!}</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach (Reg::GENDERS as $g)
                                <label class="cursor-pointer">
                                    <input type="radio" name="gender" value="{{ $g }}" @checked(old('gender') === $g) required class="peer sr-only">
                                    <span class="inline-block rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-700 transition peer-checked:border-[#0045B5] peer-checked:bg-[#0045B5] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-[#0045B5]/30">{{ $g }}</span>
                                </label>
                            @endforeach
                        </div>
                        @if ($err('gender'))<p class="mt-1 text-xs text-red-600">{{ $err('gender') }}</p>@endif
                    </div>
                    <div>
                        <label for="aadhaar_no" class="{{ $label }}">Aadhaar Number <span class="text-xs font-normal text-slate-400">(optional)</span></label>
                        <input id="aadhaar_no" type="text" name="aadhaar_no" value="{{ old('aadhaar_no') }}" maxlength="14" inputmode="numeric" placeholder="12 digits" class="{{ $input }} {{ $bad('aadhaar_no') }}">
                        @if ($err('aadhaar_no'))<p class="mt-1 text-xs text-red-600">{{ $err('aadhaar_no') }}</p>@endif
                    </div>
                    <div>
                        <label for="previous_class" class="{{ $label }}">Last Class Attended <span class="text-xs font-normal text-slate-400">(if any)</span></label>
                        <input id="previous_class" type="text" name="previous_class" value="{{ old('previous_class') }}" maxlength="30" placeholder="e.g. UKG, Class III" class="{{ $input }} {{ $bad('previous_class') }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="previous_school" class="{{ $label }}">Previous School <span class="text-xs font-normal text-slate-400">(if any)</span></label>
                        <input id="previous_school" type="text" name="previous_school" value="{{ old('previous_school') }}" maxlength="255" placeholder="Name and place of the previous school" class="{{ $input }} {{ $bad('previous_school') }}">
                    </div>
                </div>
            </div>

            {{-- 3. Parents --}}
            <div class="{{ $card }}">
                <h2 class="{{ $cardTitle }}"><span class="{{ $num }}">3</span> Parent / Guardian Details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="father_name" class="{{ $label }}">Father's Name {!! $req !!}</label>
                        <input id="father_name" type="text" name="father_name" value="{{ old('father_name') }}" required maxlength="255" class="{{ $input }} {{ $bad('father_name') }}">
                        @if ($err('father_name'))<p class="mt-1 text-xs text-red-600">{{ $err('father_name') }}</p>@endif
                    </div>
                    <div>
                        <label for="father_occupation" class="{{ $label }}">Father's Occupation</label>
                        <input id="father_occupation" type="text" name="father_occupation" value="{{ old('father_occupation') }}" maxlength="255" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="mother_name" class="{{ $label }}">Mother's Name {!! $req !!}</label>
                        <input id="mother_name" type="text" name="mother_name" value="{{ old('mother_name') }}" required maxlength="255" class="{{ $input }} {{ $bad('mother_name') }}">
                        @if ($err('mother_name'))<p class="mt-1 text-xs text-red-600">{{ $err('mother_name') }}</p>@endif
                    </div>
                    <div>
                        <label for="mother_occupation" class="{{ $label }}">Mother's Occupation</label>
                        <input id="mother_occupation" type="text" name="mother_occupation" value="{{ old('mother_occupation') }}" maxlength="255" class="{{ $input }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="guardian_name" class="{{ $label }}">Guardian's Name <span class="text-xs font-normal text-slate-400">(if other than parents)</span></label>
                        <input id="guardian_name" type="text" name="guardian_name" value="{{ old('guardian_name') }}" maxlength="255" class="{{ $input }}">
                    </div>
                </div>
            </div>

            {{-- 4. Contact --}}
            <div class="{{ $card }}">
                <h2 class="{{ $cardTitle }}"><span class="{{ $num }}">4</span> Contact Details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="{{ $label }}">Mobile Number {!! $req !!}</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="15" inputmode="numeric" placeholder="10-digit mobile number" class="{{ $input }} {{ $bad('phone') }}">
                        @if ($err('phone'))<p class="mt-1 text-xs text-red-600">{{ $err('phone') }}</p>@endif
                    </div>
                    <div>
                        <label for="alt_phone" class="{{ $label }}">Alternate Mobile Number</label>
                        <input id="alt_phone" type="tel" name="alt_phone" value="{{ old('alt_phone') }}" maxlength="15" inputmode="numeric" class="{{ $input }} {{ $bad('alt_phone') }}">
                        @if ($err('alt_phone'))<p class="mt-1 text-xs text-red-600">{{ $err('alt_phone') }}</p>@endif
                    </div>
                    <div class="sm:col-span-2">
                        <label for="email" class="{{ $label }}">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" class="{{ $input }} {{ $bad('email') }}">
                        @if ($err('email'))<p class="mt-1 text-xs text-red-600">{{ $err('email') }}</p>@endif
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="{{ $label }}">Residential Address {!! $req !!}</label>
                        <textarea id="address" name="address" rows="3" required maxlength="1000" placeholder="House no., street, locality, city, PIN code" class="{{ $input }} {{ $bad('address') }}">{{ old('address') }}</textarea>
                        @if ($err('address'))<p class="mt-1 text-xs text-red-600">{{ $err('address') }}</p>@endif
                    </div>
                </div>
            </div>

            {{-- 5. Other --}}
            <div class="{{ $card }}">
                <h2 class="{{ $cardTitle }}"><span class="{{ $num }}">5</span> Other Information</h2>
                <label class="flex cursor-pointer items-start gap-3 rounded-lg bg-[#F5F8FD] p-4 text-sm text-slate-700">
                    <input type="checkbox" name="transport_required" value="1" @checked(old('transport_required')) class="mt-0.5 h-4 w-4 accent-[#0045B5]">
                    <span><strong class="text-[#0045B5]">School van transport required</strong><br><span class="text-xs text-slate-500">Tick if your child will use the school van service.</span></span>
                </label>
                <div class="mt-5">
                    <label for="message" class="{{ $label }}">Questions or Message for the School</label>
                    <textarea id="message" name="message" rows="3" maxlength="3000" class="{{ $input }} {{ $bad('message') }}">{{ old('message') }}</textarea>
                </div>
            </div>

            {{-- Declaration + submit --}}
            <div class="rounded-xl bg-[#0045B5] p-5 text-white shadow-xl sm:p-6">
                <label class="flex cursor-pointer items-start gap-3 text-sm">
                    <input type="checkbox" name="agree" value="1" required @checked(old('agree')) class="mt-0.5 h-4 w-4 accent-yellow-400">
                    <span>I confirm that the information given above is correct. I understand that admission is subject to eligibility,
                        document verification and seat availability.</span>
                </label>
                @if ($err('agree'))<p class="mt-2 text-xs text-yellow-300">{{ $err('agree') }}</p>@endif
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-white/70"><span class="text-red-300">*</span> Required fields</p>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-md bg-yellow-400 px-6 py-2.5 text-sm font-semibold text-[#0045B5] shadow transition hover:bg-white">
                        <i class="fas fa-paper-plane"></i> Submit Registration
                    </button>
                </div>
            </div>
        </form>
        @endif
    </div>

    @if (session('reg_success') || $errors->any())
        <script>document.addEventListener('DOMContentLoaded', () => document.getElementById('registration').scrollIntoView());</script>
    @endif
</section>

<script>
// Shows the child's age and compares it with the class's indicative minimum age (a hint only; the office decides).
(function () {
    const cls = document.getElementById('class_applied');
    const dob = document.getElementById('dob');
    const hint = document.getElementById('ageHint');
    if (!cls || !dob || !hint) return;

    const fmt = m => Math.floor(m / 12) + ' years' + (m % 12 ? ' ' + (m % 12) + ' months' : '');

    function update() {
        if (!dob.value) { hint.classList.add('hidden'); return; }
        const b = new Date(dob.value), t = new Date();
        let months = (t.getFullYear() - b.getFullYear()) * 12 + (t.getMonth() - b.getMonth());
        if (t.getDate() < b.getDate()) months--;
        if (months < 0) { hint.classList.add('hidden'); return; }

        const opt = cls.options[cls.selectedIndex];
        const min = opt && opt.dataset.min ? +opt.dataset.min : null;
        let text = 'Age today: ' + fmt(months) + '.', color = 'text-slate-500';
        if (min !== null) {
            if (months >= min) { text += ' Meets the indicative minimum for ' + opt.value + ' (' + fmt(min) + ').'; color = 'text-green-600'; }
            else { text += ' Indicative minimum for ' + opt.value + ' is ' + fmt(min) + '. Please confirm with the school office.'; color = 'text-amber-600'; }
        }
        hint.textContent = text;
        hint.className = 'mt-1.5 text-xs ' + color;
    }
    cls.addEventListener('change', update);
    dob.addEventListener('change', update);
    update();
})();
</script>
@endsection
