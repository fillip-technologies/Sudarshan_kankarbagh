<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    public function create()
    {
        return view('pages.feedback.feedback');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:20',
            'you_are'       => ['required', Rule::in(Feedback::YOU_ARE)],
            'feedback_type' => ['required', Rule::in(Feedback::TYPES)],
            'satisfaction'  => ['required', Rule::in(Feedback::SATISFACTION)],
            'area'          => ['required', Rule::in(Feedback::AREAS)],
            'suggestions'   => 'nullable|string|max:5000',
            'comments'      => 'nullable|string|max:5000',
            'message'       => 'nullable|string|max:5000',
            'agree'         => 'accepted',
        ], [
            'agree.accepted' => 'Please tick "I agree with the information given above".',
        ]);

        unset($data['agree']);
        $data['consent_follow_up'] = $request->boolean('consent_follow_up');

        Feedback::create($data);

        return redirect()->route('feedback')->with('feedback_success', 'Thank you! Your feedback has been submitted.');
    }

    // Admin only
    public function index()
    {
        $feedbacks = Feedback::latest()->get();
        return view('admin.feedback', compact('feedbacks'));
    }

    public function destroy($id)
    {
        Feedback::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Feedback deleted successfully.');
    }
}
