@extends('admin.include.layout')

@section('title', 'Admission Registrations')

{{--
    Admin > Admission Registrations (from /online-registration). AdmissionController@index.
    Filter by status / class / search, open a row to see every detail, change status + note, delete, export to Excel.
    A hidden full table (#admissionExport) keeps every field for the export.
--}}
@section('content')
@php
    use App\Models\AdmissionRegistration as Reg;

    $statusColor = [
        'New'       => 'bg-[#0045B5] text-white',
        'Contacted' => 'bg-yellow-400 text-[#0045B5]',
        'Admitted'  => 'bg-green-500 text-white',
        'Rejected'  => 'bg-red-500 text-white',
    ];
    $filtered = request()->filled('status') || request()->filled('class') || request()->filled('q');
    $total = $counts->sum();
    $age = fn ($r) => $r->dob ? $r->dob->diff(now())->format('%y y %m m') : '-';
    $details = fn ($r) => [
        'Student' => [
            'Name' => $r->student_name,
            'Date of Birth' => $r->dob?->format('d M Y') . ' (' . $age($r) . ')',
            'Gender' => $r->gender,
            'Aadhaar' => $r->aadhaar_no,
            'Previous School' => $r->previous_school,
            'Last Class' => $r->previous_class,
        ],
        'Parents' => [
            'Father' => $r->father_name . ($r->father_occupation ? " ({$r->father_occupation})" : ''),
            'Mother' => $r->mother_name . ($r->mother_occupation ? " ({$r->mother_occupation})" : ''),
            'Guardian' => $r->guardian_name,
        ],
        'Contact' => [
            'Mobile' => $r->phone,
            'Alternate' => $r->alt_phone,
            'Email' => $r->email,
            'Address' => $r->address,
            'Transport' => $r->transport_required ? 'Required' : 'Not required',
        ],
    ];
@endphp

<div class="mx-auto max-w-7xl">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Admission Registrations</h1>
            <p class="text-sm text-gray-500">
                {{ $registrations->count() }} {{ Str::plural('registration', $registrations->count()) }}{{ $filtered ? ' (filtered)' : '' }}, newest first
                · Public form: <a href="{{ route('online-registration') }}" target="_blank" class="text-[#0045B5] hover:underline">/online-registration</a>
            </p>
        </div>
        <button type="button" onclick="exportToExcel()" @disabled($registrations->isEmpty())
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fas fa-file-excel"></i> Export to Excel
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    {{-- Status tabs --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.admissions.index', request()->except('status')) }}"
            class="rounded-full px-3 py-1.5 text-sm font-medium {{ request('status') ? 'bg-white text-gray-600 shadow-sm hover:bg-gray-50' : 'bg-gray-800 text-white' }}">
            All <span class="ml-1 opacity-70">{{ $total }}</span>
        </a>
        @foreach (Reg::STATUSES as $s)
            <a href="{{ route('admin.admissions.index', array_merge(request()->except('status'), ['status' => $s])) }}"
                class="rounded-full px-3 py-1.5 text-sm font-medium {{ request('status') === $s ? $statusColor[$s] : 'bg-white text-gray-600 shadow-sm hover:bg-gray-50' }}">
                {{ $s }} <span class="ml-1 opacity-70">{{ $counts[$s] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="min-w-[220px] flex-1">
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Student, father, mobile or reg. no."
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#0045B5] focus:outline-none focus:ring-2 focus:ring-[#0045B5]/20">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500">Class</label>
            <select name="class" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#0045B5] focus:outline-none">
                <option value="">All classes</option>
                @foreach (array_keys(Reg::CLASSES) as $c)
                    <option value="{{ $c }}" @selected(request('class') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg bg-[#0045B5] px-4 py-2 text-sm font-semibold text-white hover:bg-[#003a99]"><i class="fas fa-filter mr-1"></i> Apply</button>
        @if ($filtered)
            <a href="{{ route('admin.admissions.index') }}" class="px-2 py-2 text-sm text-gray-500 hover:text-gray-800">Clear</a>
        @endif
    </form>

    @if ($registrations->isEmpty())
        <div class="rounded-xl bg-white p-10 text-center text-gray-500 shadow">
            <i class="fas fa-user-graduate text-3xl text-gray-300"></i>
            <p class="mt-3">{{ $filtered ? 'No registrations match these filters.' : 'No admission registrations yet.' }}</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($registrations as $r)
                <details class="group overflow-hidden rounded-xl bg-white shadow">
                    <summary class="flex cursor-pointer list-none flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3 hover:bg-gray-50 [&::-webkit-details-marker]:hidden">
                        <i class="fas fa-chevron-right text-xs text-gray-400 transition group-open:rotate-90"></i>
                        <div class="min-w-[180px] flex-1">
                            <p class="font-semibold text-gray-800">{{ $r->student_name }}</p>
                            <p class="font-mono text-xs text-gray-500">{{ $r->registration_no }}</p>
                        </div>
                        <span class="rounded bg-[#0045B5]/10 px-2 py-0.5 text-xs font-semibold text-[#0045B5]">{{ $r->class_applied }}</span>
                        <div class="w-44 text-sm">
                            <p class="truncate text-gray-700">{{ $r->father_name }}</p>
                            <a href="tel:{{ $r->phone }}" onclick="event.stopPropagation()" class="text-xs text-[#0045B5] hover:underline">{{ $r->phone }}</a>
                        </div>
                        @if ($r->transport_required)
                            <span title="Transport required" class="text-yellow-500"><i class="fas fa-van-shuttle"></i></span>
                        @endif
                        <span class="w-24 text-xs text-gray-500">{{ $r->created_at->format('d M Y') }}<br>{{ $r->created_at->format('H:i') }}</span>
                        <span class="w-24 rounded px-2 py-1 text-center text-xs font-semibold {{ $statusColor[$r->status] ?? 'bg-gray-400 text-white' }}">{{ $r->status }}</span>
                    </summary>

                    <div class="grid gap-6 border-t border-gray-100 bg-gray-50/60 p-5 lg:grid-cols-4">
                        @foreach ($details($r) as $group => $rows)
                            <div>
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $group }}</p>
                                <dl class="space-y-1.5 text-sm">
                                    @foreach ($rows as $k => $v)
                                        @if (filled($v))
                                            <div><dt class="inline text-gray-500">{{ $k }}:</dt> <dd class="inline break-words text-gray-800">{{ $v }}</dd></div>
                                        @endif
                                    @endforeach
                                </dl>
                            </div>
                        @endforeach

                        <div>
                            @if ($r->message)
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">Message</p>
                                <p class="mb-4 whitespace-pre-line break-words text-sm text-gray-800">{{ $r->message }}</p>
                            @endif

                            <form action="{{ route('admin.admissions.update', $r) }}" method="POST" class="space-y-2">
                                @csrf @method('PATCH')
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Status &amp; office note</p>
                                <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                                    @foreach (Reg::STATUSES as $s)
                                        <option value="{{ $s }}" @selected($r->status === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <textarea name="admin_note" rows="2" maxlength="2000" placeholder="Note (only visible to admin)"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ $r->admin_note }}</textarea>
                                <button class="w-full rounded-lg bg-[#0045B5] px-3 py-2 text-sm font-semibold text-white hover:bg-[#003a99]"><i class="fas fa-save mr-1"></i> Save</button>
                            </form>
                            <form action="{{ route('admin.admissions.destroy', $r) }}" method="POST" class="mt-2">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete registration {{ $r->registration_no }}? This cannot be undone.')"
                                    class="w-full rounded-lg border border-red-200 px-3 py-2 text-sm text-red-600 hover:bg-red-50"><i class="fas fa-trash mr-1"></i> Delete</button>
                            </form>
                        </div>
                    </div>
                </details>
            @endforeach
        </div>

        {{-- Hidden: every field, one column each, for the Excel export --}}
        <table id="admissionExport" class="hidden">
            <thead><tr>
                <th>Reg. No.</th><th>Session</th><th>Class</th><th>Student Name</th><th>Date of Birth</th><th>Gender</th><th>Aadhaar</th>
                <th>Previous School</th><th>Last Class</th><th>Father</th><th>Father Occupation</th><th>Mother</th><th>Mother Occupation</th>
                <th>Guardian</th><th>Mobile</th><th>Alternate Mobile</th><th>Email</th><th>Address</th><th>Transport</th><th>Message</th>
                <th>Status</th><th>Office Note</th><th>Submitted At</th>
            </tr></thead>
            <tbody>
                @foreach ($registrations as $r)
                    <tr>
                        <td>{{ $r->registration_no }}</td><td>{{ $r->session }}</td><td>{{ $r->class_applied }}</td><td>{{ $r->student_name }}</td>
                        <td>{{ $r->dob?->format('d-m-Y') }}</td><td>{{ $r->gender }}</td><td>{{ $r->aadhaar_no }}</td><td>{{ $r->previous_school }}</td>
                        <td>{{ $r->previous_class }}</td><td>{{ $r->father_name }}</td><td>{{ $r->father_occupation }}</td><td>{{ $r->mother_name }}</td>
                        <td>{{ $r->mother_occupation }}</td><td>{{ $r->guardian_name }}</td><td>{{ $r->phone }}</td><td>{{ $r->alt_phone }}</td>
                        <td>{{ $r->email }}</td><td>{{ $r->address }}</td><td>{{ $r->transport_required ? 'Yes' : 'No' }}</td><td>{{ $r->message }}</td>
                        <td>{{ $r->status }}</td><td>{{ $r->admin_note }}</td><td>{{ $r->created_at->format('d M, Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportToExcel() {
    var wb = XLSX.utils.table_to_book(document.getElementById("admissionExport"), { sheet: "Admissions", display: false, raw: true });
    XLSX.writeFile(wb, "admission_registrations.xlsx");
}
</script>
@endsection
