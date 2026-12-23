<!-- Enquiry Modal -->
@php
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-[#0045B5] focus:bg-white focus:ring-4 focus:ring-[#0045B5]/15';
    $iconClass = 'pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400';
@endphp

<div id="enquiryModal"
    class="{{ $errors->any() && old('form_source') !== 'inline' ? 'flex' : 'hidden' }} fixed inset-0 z-[9998] items-center justify-center overflow-y-auto bg-black/60 p-3 backdrop-blur-sm sm:p-6">

    <div class="relative my-auto w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl shadow-black/40 md:grid md:grid-cols-5">

        <!-- Close Button -->
        <button id="closeModal" type="button" aria-label="Close"
            class="absolute right-3 top-3 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-slate-500 shadow transition hover:bg-slate-100 hover:text-slate-800 md:bg-slate-100">
            <i class="fas fa-times"></i>
        </button>

        <!-- Left / top panel: brand + title -->
        <div class="relative overflow-hidden bg-[#0045B5] px-6 py-6 text-white md:col-span-2 md:flex md:flex-col md:items-center md:justify-center md:px-8 md:py-12 md:text-center">
            <span class="pointer-events-none absolute -left-16 -top-16 h-52 w-52 rounded-full bg-white/10"></span>
            <span class="pointer-events-none absolute -bottom-20 -right-12 h-60 w-60 rounded-full bg-white/10"></span>

            <div class="relative flex items-center gap-4 pr-10 md:flex-col md:gap-0 md:pr-0">
                <img src="{{ asset('sudharsan-logo.png') }}" alt="Logo"
                    class="h-16 w-16 rounded-full bg-white p-0.5 shadow-lg ring-4 ring-white/30 md:mb-6 md:h-32 md:w-32">
                <div>
                    <h2 class="text-xl font-bold tracking-wide md:text-3xl">Enquiry Form</h2>
                    <span class="mt-2 hidden h-1 w-12 rounded-full bg-white/70 md:mx-auto md:block"></span>
                    <p class="mt-1 text-xs leading-relaxed text-white/90 md:mt-4 md:text-sm">
                        Fill out the details below and our team will get back to you soon.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="max-h-[78vh] overflow-y-auto p-5 sm:p-8 md:col-span-3 md:max-h-[90vh]">
            <form class="space-y-4" action="{{ route('enquery.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="relative">
                        <i class="fas fa-user-graduate {{ $iconClass }}"></i>
                        <input type="text" placeholder="Student Name*" name="student_name" value="{{ old('student_name') }}"
                            class="{{ $inputClass }}" />
                    </div>

                    <div class="relative">
                        <i class="fas fa-phone-alt {{ $iconClass }}"></i>
                        <input type="tel" placeholder="Mobile Number*" name="mobile_number"
                            value="{{ old('mobile_number') }}" class="{{ $inputClass }}" />
                    </div>

                    <div class="relative">
                        <i class="fas fa-user {{ $iconClass }}"></i>
                        <input type="text" placeholder="Father's Name*" name="father_name" value="{{ old('father_name') }}"
                            class="{{ $inputClass }}" />
                    </div>

                    <div class="relative">
                        <i class="fas fa-user {{ $iconClass }}"></i>
                        <input type="text" placeholder="Mother's Name*" name="mother_name" value="{{ old('mother_name') }}"
                            class="{{ $inputClass }}" />
                    </div>

                    <div class="relative">
                        <i class="fas fa-book-open {{ $iconClass }}"></i>
                        <select name="class" id="classSelect"
                            class="{{ $inputClass }} appearance-none text-slate-800">
                            <option value="" disabled {{ old('class') ? '' : 'selected' }}>Select Class*</option>
                            @foreach (['Pre-Nursery', 'Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'] as $cls)
                                <option value="{{ $cls }}" {{ old('class') == $cls ? 'selected' : '' }}>
                                    {{ $cls }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                    </div>

                    <div class="relative">
                        <i class="fas fa-map-marker-alt {{ $iconClass }}"></i>
                        <input type="text" placeholder="Current Location*" name="current_location"
                            value="{{ old('current_location') }}" class="{{ $inputClass }}" />
                    </div>
                </div>

                <div class="relative">
                    <i class="fas fa-comment-dots absolute left-3.5 top-3.5 text-sm text-slate-400"></i>
                    <textarea placeholder="Message*" rows="4" name="message"
                        class="{{ $inputClass }} resize-none">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                    class="group flex w-full items-center justify-center gap-2 rounded-xl bg-[#0045B5] py-3 font-semibold text-white shadow-lg shadow-[#0045B5]/30 transition-all duration-300 hover:bg-[#0045B5]/90 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#0045B5]/30">
                    Submit Enquiry
                    <i class="fas fa-arrow-right text-sm transition-transform duration-300 group-hover:translate-x-1"></i>
                </button>
            </form>

            <p class="mt-4 flex items-center justify-center gap-2 text-center text-xs text-slate-400">
                <i class="fas fa-lock"></i>
                We respect your privacy. Your information will not be shared.
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Open / close the enquiry pop-up from anywhere: onclick="openEnquiryForm()" (e.g. the navbar "Admission Enquiry" button)
    window.openEnquiryForm = function () {
        const modal = document.getElementById("enquiryModal");
        if (!modal) return;
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.style.overflow = "hidden";
    };
    window.closeEnquiryForm = function () {
        const modal = document.getElementById("enquiryModal");
        if (!modal) return;
        modal.classList.add("hidden");
        modal.classList.remove("flex");
        document.body.style.overflow = "";
    };

    document.addEventListener("DOMContentLoaded", function() {
        const closeModal = document.getElementById("closeModal");
        const modal = document.getElementById("enquiryModal");

        if (closeModal && modal) {
            closeModal.addEventListener("click", window.closeEnquiryForm);
            // click on the dark background or Esc also closes it
            modal.addEventListener("click", (e) => { if (e.target === modal) window.closeEnquiryForm(); });
            document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !modal.classList.contains("hidden")) window.closeEnquiryForm(); });
        }
    });
</script>


@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#0045B5',
        });
    </script>
@endif

<!-- SweetAlert: Validation Errors -->
@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#E3342F',
        });
    </script>
@endif
