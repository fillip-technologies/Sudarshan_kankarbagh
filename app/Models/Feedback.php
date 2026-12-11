<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'name', 'email', 'phone', 'you_are', 'feedback_type', 'satisfaction',
        'area', 'suggestions', 'consent_follow_up', 'comments', 'message',
    ];

    protected $casts = ['consent_follow_up' => 'boolean'];

    // Dropdown choices, shared by the public form, the validation and the admin page.
    public const YOU_ARE = ['Parent', 'Student', 'Alumni', 'Teacher / Staff', 'Visitor', 'Other'];
    public const TYPES = ['Appreciation', 'Suggestion', 'Complaint', 'General'];
    public const SATISFACTION = ['Excellent', 'Very Good', 'Good', 'Average', 'Poor'];
    public const AREAS = ['Academics', 'Teachers', 'Infrastructure', 'Transport', 'Sports & Activities', 'Administration', 'Fees', 'Safety & Security', 'Other'];
}
