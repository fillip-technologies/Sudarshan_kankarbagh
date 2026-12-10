<?php

namespace App\Http\Controllers;
use App\Models\Enenquirie;
use Illuminate\Http\Request;
class FormController extends Controller
{
public function storeData(Request $request)
{
    $request->validate([
        'student_name'      => 'required|string|max:255',
        'mobile_number'     => 'required|string|max:20',
        'father_name'       => 'required|string|max:255',
        'mother_name'       => 'required|string|max:255',
        'class'             => 'required|string|max:50',
        'current_location'  => 'required|string|max:255',
        'message'           => 'required|string',
    ]);


    Enenquirie::create([
        'student_name'      => $request->student_name,
        'mobile_number'     => $request->mobile_number,
        'father_name'       => $request->father_name,
        'mother_name'       => $request->mother_name,
        'class'             => $request->class,
        'current_location'  => $request->current_location,
        'message'           => $request->message,
    ]);


    return redirect()->back()->with('success', 'Student data submitted successfully.');
}


public function listEnc(){
    
    $enquiries = Enenquirie::all();
    return view('admin.enenquiries',compact('enquiries'));

}

public function deleteEnquiry($id)
{
    $enquiry = Enenquirie::find($id);

    if (!$enquiry) {
        return redirect()->back()->with('error', 'Enquiry not found.');
    }

    $enquiry->delete();

    return redirect()->back()->with('success', 'Enquiry deleted successfully.');
}

}
