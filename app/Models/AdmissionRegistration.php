<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionRegistration extends Model
{
    protected $fillable = [
        'registration_no', 'session', 'class_applied',
        'student_name', 'dob', 'gender', 'aadhaar_no', 'previous_school', 'previous_class',
        'father_name', 'father_occupation', 'mother_name', 'mother_occupation', 'guardian_name',
        'phone', 'alt_phone', 'email', 'address',
        'transport_required', 'message', 'status', 'admin_note',
    ];

    protected $casts = [
        'dob' => 'date',
        'transport_required' => 'boolean',
    ];

    // Session shown on the admission pages and saved with each registration. Change it here only.
    public const SESSION = '2027–28';

    // Class => indicative minimum age in months (from the school's content, "Age Eligibility").
    public const CLASSES = [
        'Pre-Nursery' => 30,
        'Nursery'     => 36,
        'LKG'         => 48,
        'UKG'         => 60,
        'Class I'     => 72,
        'Class II'    => 84,
        'Class III'   => 96,
        'Class IV'    => 108,
        'Class V'     => 120,
        'Class VI'    => 132,
        'Class VII'   => 144,
        'Class VIII'  => 156,
    ];

    public const GENDERS = ['Male', 'Female', 'Other'];

    public const STATUSES = ['New', 'Contacted', 'Admitted', 'Rejected'];

    // "2 years 6 months" style label for a class's minimum age.
    public static function minAgeLabel(string $class): string
    {
        $m = self::CLASSES[$class] ?? 0;
        $y = intdiv($m, 12);
        $r = $m % 12;

        return $y . ' years' . ($r ? " {$r} months" : '');
    }

    // SCS/2027-28/0001 style number, made after the row is saved so the id is known.
    public static function makeNumber(int $id): string
    {
        return 'SCS/' . str_replace('–', '-', self::SESSION) . '/' . str_pad($id, 4, '0', STR_PAD_LEFT);
    }
}
