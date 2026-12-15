<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacilityHomeImage;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FacilityImageController extends Controller
{
    private const UPLOAD_DIR = 'uploads/facilities-home';

    public function index()
    {
        $facilities = include resource_path('data/facilities.php');
        $overrides = FacilityHomeImage::all()->keyBy('slug');

        return view('admin.facilities-images.index', compact('facilities', 'overrides'));
    }

    public function update(Request $request, string $slug)
    {
        $facility = $this->findFacility($slug);

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'home_pos' => 'nullable|string|max:30',
        ], [
            'image.required' => 'Please select an image to upload.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Please upload a JPG, PNG, WEBP, or GIF image.',
            'image.max' => 'The image must be smaller than 10 MB.',
        ]);

        $existing = FacilityHomeImage::where('slug', $slug)->first();
        if ($existing) {
            $this->deleteImage($existing->home_image);
        }

        $savedPath = $this->saveImage($request->file('image'), $slug);

        FacilityHomeImage::updateOrCreate(
            ['slug' => $slug],
            [
                'home_image' => $savedPath,
                'home_pos' => $request->filled('home_pos') ? trim((string) $request->input('home_pos')) : null,
            ]
        );

        return redirect()->route('admin.facilities-images.index')
            ->with('success', $facility['title'] . ' homepage image updated successfully.');
    }

    public function destroy(string $slug)
    {
        $facility = $this->findFacility($slug);
        $existing = FacilityHomeImage::where('slug', $slug)->first();

        if ($existing) {
            $this->deleteImage($existing->home_image);
            $existing->delete();
        }

        return redirect()->route('admin.facilities-images.index')
            ->with('success', $facility['title'] . ' reset to default homepage image.');
    }

    private function findFacility(string $slug): array
    {
        $facilities = include resource_path('data/facilities.php');
        $facility = collect($facilities)->firstWhere('slug', $slug);
        abort_unless($facility, 404);

        return $facility;
    }

    private function saveImage(UploadedFile $file, string $slug): string
    {
        $dir = public_path(self::UPLOAD_DIR);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $name = $slug . '-' . date('Ymd-His') . '-' . Str::random(4) . '.' . $ext;

        $file->move($dir, $name);
        $finalPath = ImageOptimizer::shrink($dir . DIRECTORY_SEPARATOR . $name, 1200, 82, true);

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
