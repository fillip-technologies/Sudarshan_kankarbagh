<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaCoverage;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaCoverageController extends Controller
{
    private const UPLOAD_DIR = 'uploads/media-coverage';

    public function index()
    {
        $items = MediaCoverage::orderBy('sort_order')
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.media-coverage.index', compact('items'));
    }

    public function create()
    {
        return view('admin.media-coverage.form', [
            'item' => new MediaCoverage(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, isCreate: true);
        $data['image'] = $this->saveImage($request->file('image'));

        MediaCoverage::create($data);

        return redirect()->route('admin.media-coverage.index')
            ->with('success', 'Media coverage added successfully.');
    }

    public function edit(MediaCoverage $media_coverage)
    {
        return view('admin.media-coverage.form', ['item' => $media_coverage]);
    }

    public function update(Request $request, MediaCoverage $media_coverage)
    {
        $data = $this->validated($request, isCreate: false);

        if ($request->hasFile('image')) {
            $this->deleteImage($media_coverage->image);
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $media_coverage->update($data);

        return redirect()->route('admin.media-coverage.index')
            ->with('success', 'Media coverage updated successfully.');
    }

    public function destroy(MediaCoverage $media_coverage)
    {
        $this->deleteImage($media_coverage->image);
        $media_coverage->delete();

        return redirect()->route('admin.media-coverage.index')
            ->with('success', 'Media coverage deleted successfully.');
    }

    private function validated(Request $request, bool $isCreate): array
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'media_name'     => 'nullable|string|max:150',
            'published_date' => 'nullable|date',
            'description'    => 'nullable|string|max:2000',
            'link'           => 'nullable|url|max:500',
            'image'          => ($isCreate ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'sort_order'     => 'nullable|integer|min:0|max:9999',
        ], [
            'image.required' => 'Please upload a media coverage photo or newspaper clipping.',
            'image.image'    => 'The uploaded file must be an image.',
            'image.mimes'    => 'Please upload a JPG, PNG, WEBP, or GIF image.',
            'image.max'      => 'The image must be smaller than 10 MB.',
        ]);

        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function saveImage(UploadedFile $file): string
    {
        $dir = public_path(self::UPLOAD_DIR);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $base = Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 60, '') ?: 'media';
        $name = date('Ymd-His') . '-' . Str::random(5) . '-' . $base . '.' . $ext;

        $file->move($dir, $name);
        $finalPath = ImageOptimizer::shrink($dir . DIRECTORY_SEPARATOR . $name, 1920, 82, true);

        return self::UPLOAD_DIR . '/' . basename($finalPath);
    }

    private function deleteImage(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, self::UPLOAD_DIR . '/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
