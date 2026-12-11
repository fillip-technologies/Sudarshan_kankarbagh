<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        return view('admin.slider.index', compact('sliders'));
    }
    
    public function fetch_slider_img()
    {
        $sliders = Slider::all();
         return response()->json([
            'success' => true,
            'data' => $sliders
        ]);
    }

    public function create()
    {
        return view('admin.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slider_img'  => 'required|image',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($request->hasFile('slider_img')) {
            $image = $request->file('slider_img');
            $name = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('image/Home Page/'), $name);

            Slider::create([
                'slider_img'  => 'image/Home Page/' . basename(\App\Support\ImageOptimizer::shrink(public_path('image/Home Page/' . $name), 1920, 82, true)) /* shrunk; path without the site address (2026-12-11) */,
                'title'       => $request->title,
                'description' => $request->description,
            ]);
        }

        return redirect()->route('admin.slider.index')->with('success', 'Slider uploaded successfully.');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'slider_img' => 'nullable|image',
        ]);

        if ($request->hasFile('slider_img')) {
            $image = $request->file('slider_img');
            $name = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('image/Home Page/'), $name);
            $slider->slider_img = 'image/Home Page/' . basename(\App\Support\ImageOptimizer::shrink(public_path('image/Home Page/' . $name), 1920, 82, true)) /* shrunk; path without the site address (2026-12-11) */;
        }

        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->save();

        return redirect()->route('admin.slider.index')->with('success', 'Slider updated successfully!');
    }



    public function destroy(Slider $slider)
    {
        $path = parse_url($slider->slider_img, PHP_URL_PATH);
        $filePath = public_path($path);

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $slider->delete();

        return redirect()->route('admin.slider.index')->with('success', 'Image deleted.');
    }
}

