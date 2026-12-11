{{--
    Careers page (/careers). Content from the school's "9. Careers" text (2026-12-11):
    documents to keep ready, application guidelines.
    Job cards come from Admin > Manage Career Openings (career_openings table); none = a short "no openings" note.
    Apply by email (main way), or online with the "Apply Online" form below, which posts to route('career.store')
    and shows in Admin > Careers (/career/list).
    Master Poppins font, blue #0045B5 / white / yellow.
--}}
@php
    $email = 'principalscskankarbagh@gmail.com';
    // Job cards: Admin > Manage Career Openings (only the ones marked "Show")
    $posts = \App\Models\CareerOpening::shown()->get();
    $documents = [
        'PAN Card',
        'Aadhaar Card (not mandatory)',
        'Passport size photo',
        'B.Ed. degree certificate',
        'Post Graduate certificate (if any)',
        'Graduation degree certificate',
        '12th certificate',
        '10th certificate',
    ];
    $guidelines = [
        "Email your resume to <a href=\"mailto:$email\" class=\"font-semibold text-[#0045B5] hover:underline break-all\">$email</a>. Hard copies are also accepted during school working hours.",
        'Make sure the email ID and mobile number you give are correct. They are the main ways we will contact you during the recruitment process.',
        'Incomplete, incorrect or wrong information can lead to your application being rejected at any stage of the recruitment process, so please make sure everything is correct and accurate.',
        'Once submitted, no changes can be made to the email.',
        'Sending multiple emails is not acceptable.',
        'If shortlisted, we will contact you by email within the first week, once all emails have been checked. The email will include a process snapshot explaining the complete procedure.',
    ];
    $applyFailed = $errors->any() && old('position') !== null;
@endphp

<section class="w-full bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-10">

        {{-- Heading --}}
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">Careers</p>
            <h1 class="mt-2 text-3xl font-bold text-[#0045B5] md:text-4xl">Join Us</h1>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
            <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                Applications are invited for various teaching positions in our school through email.
            </p>
        </div>

        {{-- "Application submitted" message: shown by the site's pop-up (partials/enquiry.blade.php) --}}

        {{-- Posts --}}
        @if ($posts->isEmpty())
            <div class="mx-auto mt-10 max-w-3xl rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-slate-200">
                <i class="fas fa-briefcase text-2xl text-yellow-500"></i>
                <p class="mt-3 font-semibold text-[#0045B5]">There are no openings right now.</p>
                <p class="mt-1 text-sm text-slate-600">You can still send your resume to <a href="mailto:{{ $email }}" class="font-semibold text-[#0045B5] hover:underline break-all">{{ $email }}</a>.</p>
            </div>
        @endif
        <div class="mt-10 grid gap-6 md:grid-cols-2 {{ $posts->isEmpty() ? 'hidden' : '' }}">
            @foreach ($posts as $job)
                @php [$post, $full, $fa, $quals] = [$job->title, $job->subtitle, $job->icon, $job->points()]; @endphp
                <div class="flex flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg hover:ring-[#0045B5]">
                    <div class="flex items-center gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0045B5] text-lg text-yellow-400">
                            <i class="fas {{ $fa }}"></i>
                        </span>
                        <div>
                            <h2 class="text-xl font-bold text-[#0045B5]">{{ $post }}</h2>
                            @if ($full)<p class="text-sm text-slate-500">{{ $full }}</p>@endif
                        </div>
                    </div>
                    @if ($quals)<p class="mt-5 text-xs font-semibold uppercase tracking-wide text-slate-500">Eligibility</p>@endif
                    <ul class="mt-2 flex-1 space-y-2 text-slate-700">
                        @foreach ($quals as $q)
                            <li class="flex gap-2"><i class="fas fa-check mt-1 text-sm text-yellow-500"></i><span>{{ $q }}</span></li>
                        @endforeach
                    </ul>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="mailto:{{ $email }}?subject={{ rawurlencode('Application for ' . $post) }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#0045B5] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                            <i class="fas fa-envelope"></i> Apply by Email
                        </a>
                        <button type="button" data-position="{{ $post }}"
                            class="applyBtn inline-flex items-center gap-2 rounded-lg border border-[#0045B5] px-5 py-2.5 text-sm font-semibold text-[#0045B5] transition hover:bg-[#0045B5] hover:text-white">
                            <i class="fas fa-file-arrow-up"></i> Apply Online
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Guidelines + documents --}}
        <div class="mt-10 grid gap-6 lg:grid-cols-5">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8 lg:col-span-3">
                <h2 class="flex items-center gap-3 text-xl font-bold text-[#0045B5]">
                    <i class="fas fa-list-check text-yellow-500"></i> Guidelines
                </h2>
                <p class="mt-2 text-sm text-slate-500">Please read the guidelines below carefully.</p>
                <ol class="mt-5 space-y-4">
                    @foreach ($guidelines as $n => $g)
                        <li class="flex gap-3 text-slate-700">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#0045B5]/10 text-sm font-semibold text-[#0045B5]">{{ $n + 1 }}</span>
                            <span>{!! $g !!}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-2xl bg-[#0045B5] p-6 text-white shadow-lg sm:p-8 lg:col-span-2">
                <h2 class="flex items-center gap-3 text-xl font-bold">
                    <i class="fas fa-folder-open text-yellow-400"></i> Documents
                </h2>
                <p class="mt-2 text-sm text-white/80">Keep these documents ready in case you are shortlisted.</p>
                <ul class="mt-5 space-y-3">
                    @foreach ($documents as $d)
                        <li class="flex items-center gap-3"><i class="fas fa-file-lines text-yellow-400"></i><span>{{ $d }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Contact strip --}}
        <div class="mt-10 rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-slate-200 sm:p-8">
            <p class="text-slate-600">Send your resume to</p>
            <a href="mailto:{{ $email }}" class="mt-1 inline-block break-all text-lg font-bold text-[#0045B5] hover:underline">{{ $email }}</a>
            <p class="mt-4 text-xl font-semibold text-yellow-500">Best wishes!</p>
            <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <button type="button"
                    class="js-open-enquiry rounded-lg bg-[#0045B5] px-6 py-3 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                    Enquiry Now
                </button>
                <a href="{{ url('/contact') }}"
                    class="rounded-lg border border-[#0045B5] px-6 py-3 text-sm font-semibold text-[#0045B5] transition hover:bg-[#0045B5] hover:text-white">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Online application form (pop-up) --}}
<div id="applyModal" class="fixed inset-0 z-50 {{ $applyFailed ? 'flex' : 'hidden' }} items-center justify-center bg-black/50 p-4">
    <div class="relative max-h-full w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl sm:p-8">
        <button id="closeApply" type="button" aria-label="Close" class="absolute right-4 top-3 text-2xl text-slate-500 hover:text-red-500">&times;</button>

        <h3 class="text-center text-2xl font-bold text-[#0045B5]">Apply for <span id="jobTitle">{{ old('position') }}</span></h3>

        @if ($applyFailed)
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('career.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" id="positionInput" name="position" value="{{ old('position') }}">
            @php $in = 'w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0045B5] focus:ring-4 focus:ring-[#0045B5]/15'; @endphp

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Full Name*</label>
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="255" class="{{ $in }}">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Email*</label>
                    <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" class="{{ $in }}">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Phone*</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="15" inputmode="numeric" class="{{ $in }}">
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Upload Resume (PDF/DOC)*</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx" required class="{{ $in }}">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Cover Letter</label>
                <textarea name="cover" rows="4" class="{{ $in }}">{{ old('cover') }}</textarea>
            </div>
            <div class="pt-2 text-center">
                <button type="submit"
                    class="rounded-lg bg-[#0045B5] px-8 py-3 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-[#0045B5]">
                    Submit Application
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById("applyModal");
        const show = (on) => { modal.classList.toggle("hidden", !on); modal.classList.toggle("flex", on); };
        document.querySelectorAll(".applyBtn").forEach(btn => btn.addEventListener("click", () => {
            document.getElementById("jobTitle").textContent = btn.dataset.position;
            document.getElementById("positionInput").value = btn.dataset.position;
            show(true);
        }));
        document.getElementById("closeApply").addEventListener("click", () => show(false));
        modal.addEventListener("click", (e) => { if (e.target === modal) show(false); });
    })();
</script>
