<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    public function index()
    {
       
        $publications = Publication::latest()->paginate(10);
        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        return view('admin.publications.create');
    }

    public function edit(Publication $publication)
    {
       $publication=$publication;
        return view('admin.publications.edit', compact('publication'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:LITERATI,CAMPUS CHRONICLE,BLISS,NEWSLETTER',
            'year' => 'required',
            'month' => 'required',
            'pdf' => 'required|mimes:pdf',
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg,webp',
        ]);

        if ($request->hasFile('pdf')) {
            $filename = time() . '_' . $request->file('pdf')->getClientOriginalName();
            $request->file('pdf')->move(public_path('publications'), $filename);
            $pdfPath = 'publications/' . $filename;
        }
        
        // Upload Cover Image
        $coverImagePath = null;
        if ($request->hasFile('cover_image')) {
            $imgName = time() . '_' . $request->file('cover_image')->getClientOriginalName();
            $request->file('cover_image')->move(public_path('publications/covers'), $imgName);
            $coverImagePath = 'publications/covers/' . $imgName;
        }

        Publication::create([
            'type' => $request->type,
            'year' => $request->year,
            'month' => $request->month,
            'pdf_path' => $pdfPath,
            'cover_image' => $coverImagePath,
        ]);

        return redirect()->route('admin.get-publication.index')->with('success', 'Publication uploaded successfully.');
    }


    
    public function update(Request $request, Publication $publication)
    {
        $request->validate([
            'type' => 'required|in:LITERATI,CAMPUS CHRONICLE,BLISS,NEWSLETTER',
            'year' => 'required',
            'month' => 'required|string',
            'pdf' => 'nullable|mimes:pdf',
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg,webp',
        ]);

        $data = $request->only(['type', 'year', 'month']);

        if ($request->hasFile('pdf')) {
            // delete old file if exists
            $oldFile = public_path($publication->pdf_path);
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }

            $filename = time() . '_' . $request->file('pdf')->getClientOriginalName();
            $request->file('pdf')->move(public_path('publications'), $filename);
            $data['pdf_path'] = 'publications/' . $filename;
        }
        
           if ($request->hasFile('cover_image')) {

                $oldCover = public_path($publication->cover_image);
                if ($publication->cover_image && file_exists($oldCover)) {
                    unlink($oldCover);
                }
        
                $imgName = time() . '_' . $request->file('cover_image')->getClientOriginalName();
                $request->file('cover_image')->move(public_path('publications/covers'), $imgName);
                $data['cover_image'] = 'publications/covers/' . $imgName;
            }
            
            if ($publication->cover_image) {
                $cover = public_path($publication->cover_image);
                if (file_exists($cover)) {
                    unlink($cover);
                }
            }

        $publication->update($data);

        return redirect()->route('admin.get-publication.index')->with('success', 'Publication updated successfully.');
    }

    public function destroy(Publication $publication)
    {
        if ($publication->pdf_path) {
            $file = public_path($publication->pdf_path);
            if (file_exists($file)) {
                unlink($file);
            }
        }

        $publication->delete();

        return redirect()->route('admin.get-publication.index')->with('success', 'Publication deleted successfully.');
    }
}
