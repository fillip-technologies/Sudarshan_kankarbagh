<?php

namespace App\Http\Controllers;

use App\Models\AdmissionRegistration as Reg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdmissionController extends Controller
{
    // Public: admission process (content from the school's website brief)
    public function overview()
    {
        return view('pages.admission.admission-overview');
    }

    // Public: online registration form
    public function create()
    {
        return view('pages.admission.registration');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_applied'     => ['required', Rule::in(array_keys(Reg::CLASSES))],
            'student_name'      => 'required|string|max:255',
            'dob'               => 'required|date|before:today|after:' . now()->subYears(20)->toDateString(),
            'gender'            => ['required', Rule::in(Reg::GENDERS)],
            'aadhaar_no'        => ['nullable', 'regex:/^\d{4}\s?\d{4}\s?\d{4}$/'],
            'previous_school'   => 'nullable|string|max:255',
            'previous_class'    => 'nullable|string|max:30',
            'father_name'       => 'required|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'mother_name'       => 'required|string|max:255',
            'mother_occupation' => 'nullable|string|max:255',
            'guardian_name'     => 'nullable|string|max:255',
            'phone'             => ['required', 'regex:/^(\+91[\s-]?)?[6-9]\d{9}$/'],
            'alt_phone'         => ['nullable', 'regex:/^(\+91[\s-]?)?[6-9]\d{9}$/'],
            'email'             => 'nullable|email|max:255',
            'address'           => 'required|string|max:1000',
            'message'           => 'nullable|string|max:3000',
            'agree'             => 'accepted',
        ], [
            'dob.before'      => 'Date of birth must be a past date.',
            'dob.after'       => 'Please check the date of birth.',
            'aadhaar_no.regex' => 'Aadhaar number must be 12 digits.',
            'phone.regex'     => 'Please enter a valid 10-digit mobile number.',
            'alt_phone.regex' => 'Please enter a valid 10-digit alternate mobile number.',
            'agree.accepted'  => 'Please confirm that the information given is correct.',
        ]);

        unset($data['agree']);
        $data['aadhaar_no'] = isset($data['aadhaar_no']) ? preg_replace('/\s/', '', $data['aadhaar_no']) : null;
        $data['transport_required'] = $request->boolean('transport_required');
        $data['session'] = Reg::SESSION;
        $data['status'] = 'New';
        $data['registration_no'] = 'TMP-' . Str::random(20); // replaced below once the id is known

        $reg = DB::transaction(function () use ($data) {
            $reg = Reg::create($data);
            $reg->update(['registration_no' => Reg::makeNumber($reg->id)]);
            return $reg;
        });

        return redirect()->route('online-registration')
            ->with('reg_success', $reg->registration_no)
            ->with('reg_name', $reg->student_name);
    }

    // Admin only
    public function index(Request $request)
    {
        $query = Reg::latest();

        if ($request->filled('status') && in_array($request->status, Reg::STATUSES, true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('class') && array_key_exists($request->class, Reg::CLASSES)) {
            $query->where('class_applied', $request->class);
        }
        if ($request->filled('q')) {
            $q = '%' . $request->q . '%';
            $query->where(fn ($w) => $w->where('student_name', 'like', $q)
                ->orWhere('registration_no', 'like', $q)
                ->orWhere('father_name', 'like', $q)
                ->orWhere('phone', 'like', $q));
        }

        return view('admin.admissions', [
            'registrations' => $query->get(),
            'counts'        => Reg::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        ]);
    }

    public function update(Request $request, Reg $registration)
    {
        $registration->update($request->validate([
            'status'     => ['required', Rule::in(Reg::STATUSES)],
            'admin_note' => 'nullable|string|max:2000',
        ]));

        return back()->with('success', "Registration {$registration->registration_no} updated.");
    }

    public function destroy(Reg $registration)
    {
        $registration->delete();

        return back()->with('success', 'Registration deleted.');
    }
}
