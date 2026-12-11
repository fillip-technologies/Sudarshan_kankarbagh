<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerOpening;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CareerOpeningController extends Controller
{
    public function index()
    {
        $openings = CareerOpening::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.career-openings.index', compact('openings'));
    }

    public function create()
    {
        return view('admin.career-openings.form', ['opening' => new CareerOpening(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        CareerOpening::create($this->validated($request));
        return redirect()->route('admin.career-openings.index')->with('success', 'Career opening added.');
    }

    public function edit(CareerOpening $career_opening)
    {
        return view('admin.career-openings.form', ['opening' => $career_opening]);
    }

    public function update(Request $request, CareerOpening $career_opening)
    {
        $career_opening->update($this->validated($request));
        return redirect()->route('admin.career-openings.index')->with('success', 'Career opening updated.');
    }

    public function destroy(CareerOpening $career_opening)
    {
        $career_opening->delete();
        return redirect()->route('admin.career-openings.index')->with('success', 'Career opening deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'eligibility' => 'nullable|string|max:5000',
            'icon'        => ['required', Rule::in(array_keys(CareerOpening::ICONS))],
            'sort_order'  => 'nullable|integer|min:0|max:9999',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
