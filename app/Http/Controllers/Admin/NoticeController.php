<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\HNews;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    /**
     * Uploaded notice files (image or PDF) are saved in public/uploads/notices and their path
     * (e.g. "uploads/notices/20261210-103000-fee-structure.pdf") is stored in the existing `link`
     * column, so no database change is needed. A web address typed in "Link" is stored there too.
     */
    private const UPLOAD_DIR = 'uploads/notices';

    public function index()
    {
        // echo "hi";
        $notices = HNews::latest()->paginate(10);
        return view('admin.notice.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notice.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        $data = $request->only(['notice', 'type']);
        $data['link'] = $request->hasFile('attachment')
            ? $this->saveFile($request->file('attachment'))
            : ($request->input('link') ?: null);

        HNews::create($data);

        return redirect()->route('admin.notice.index')
            ->with('success', 'Notice created successfully.');
    }

    public function edit(HNews $notice)
    {
        return view('admin.notice.edit', compact('notice'));
    }

    public function update(Request $request, HNews $notice)
    {
        $request->validate($this->rules(), $this->messages());

        $current = $notice->link;
        $hasFile = $this->isUploadedFile($current);

        if ($request->hasFile('attachment')) {            // new file replaces whatever was there
            $this->deleteFile($current);
            $link = $this->saveFile($request->file('attachment'));
        } elseif ($request->boolean('remove_attachment')) { // "remove file" ticked
            $this->deleteFile($current);
            $link = $request->input('link') ?: null;
        } elseif ($request->filled('link')) {              // a web link typed in
            if ($hasFile) {
                $this->deleteFile($current);
            }
            $link = $request->input('link');
        } else {                                           // nothing changed: keep the uploaded file
            $link = $hasFile ? $current : null;
        }

        $notice->update([
            'notice' => $request->input('notice'),
            'type' => $request->input('type'),
            'link' => $link,
        ]);

        return redirect()->route('admin.notice.index')
            ->with('success', 'Notice updated successfully.');
    }

    public function destroy(HNews $notice)
    {
        $this->deleteFile($notice->link);
        $notice->delete();

        return redirect()->route('admin.notice.index')
            ->with('success', 'Notice deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'notice' => 'required|string',
            'link' => 'nullable|string|max:500',
            'type' => 'required|in:h,v',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:10240', // 10 MB
            'remove_attachment' => 'nullable|boolean',
        ];
    }

    private function messages(): array
    {
        return [
            'attachment.mimes' => 'Please upload an image (JPG, PNG, WEBP, GIF) or a PDF file.',
            'attachment.max' => 'The file must be smaller than 10 MB.',
            'attachment.uploaded' => 'The file could not be uploaded (it may be too large).',
        ];
    }

    private function saveFile(UploadedFile $file): string
    {
        $dir = public_path(self::UPLOAD_DIR);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $base = Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 60, '') ?: 'notice';
        $name = date('Ymd-His') . '-' . $base . '.' . $ext;

        $file->move($dir, $name);

        return self::UPLOAD_DIR . '/' . $name;
    }

    private function isUploadedFile(?string $link): bool
    {
        return $link !== null && str_starts_with($link, self::UPLOAD_DIR . '/');
    }

    private function deleteFile(?string $link): void
    {
        if ($this->isUploadedFile($link)) {
            $path = public_path($link);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
