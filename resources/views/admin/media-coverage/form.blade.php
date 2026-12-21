@extends('admin.include.layout')

@php $editing = $item->exists; @endphp

@section('title', $editing ? 'Edit Media Coverage' : 'Add Media Coverage')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">{{ $editing ? 'Edit Media Coverage' : 'Add Media Coverage' }}</h2>

    <form action="{{ $editing ? route('admin.media-coverage.update', $item) : route('admin.media-coverage.store') }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded-lg shadow-md space-y-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label class="block mb-1 font-medium text-gray-700">Headline / Title *</label>
            <input type="text" name="title" value="{{ old('title', $item->title) }}" required maxlength="255"
                   placeholder="e.g. Annual Sports Day Featured in Dainik Jagran"
                   class="w-full border rounded-lg p-2.5 focus:ring focus:ring-[#0045B5]/30">
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block mb-1 font-medium text-gray-700">Newspaper / Media Name <span class="font-normal text-gray-400">(optional)</span></label>
                <input type="text" name="media_name" value="{{ old('media_name', $item->media_name) }}" maxlength="150"
                       placeholder="e.g. Dainik Jagran, Hindustan, Prabhat Khabar"
                       class="w-full border rounded-lg p-2.5 focus:ring focus:ring-[#0045B5]/30">
                @error('media_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">Published Date <span class="font-normal text-gray-400">(optional)</span></label>
                <input type="date" name="published_date" value="{{ old('published_date', optional($item->published_date)->format('Y-m-d')) }}"
                       class="w-full border rounded-lg p-2.5 focus:ring focus:ring-[#0045B5]/30">
                @error('published_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block mb-1 font-medium text-gray-700">Short Summary <span class="font-normal text-gray-400">(optional)</span></label>
            <textarea name="description" rows="3" maxlength="2000"
                      placeholder="Brief highlight or caption for this media coverage..."
                      class="w-full border rounded-lg p-2.5 focus:ring focus:ring-[#0045B5]/30">{{ old('description', $item->description) }}</textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block mb-1 font-medium text-gray-700">Article / Video Link <span class="font-normal text-gray-400">(optional)</span></label>
                <input type="url" name="link" value="{{ old('link', $item->link) }}" maxlength="500"
                       placeholder="https://..."
                       class="w-full border rounded-lg p-2.5 focus:ring focus:ring-[#0045B5]/30">
                @error('link') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">Display Order <span class="font-normal text-gray-400">(smaller shows first)</span></label>
                <input type="number" name="sort_order" min="0" max="9999"
                       value="{{ old('sort_order', $item->sort_order ?? 0) }}"
                       class="w-full border rounded-lg p-2.5 focus:ring focus:ring-[#0045B5]/30">
                @error('sort_order') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block mb-1 font-medium text-gray-700">
                Media Clipping / Photo {{ $editing ? '(leave empty to keep current photo)' : '*' }}
            </label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" {{ $editing ? '' : 'required' }}
                   class="w-full border rounded-lg p-2">
            <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP, or GIF up to 10 MB. Automatically optimized for fast loading.</p>
            @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

            @if ($editing && $item->image && ! is_file(public_path($item->image)))
                <p class="mt-3 rounded-lg border border-orange-200 bg-orange-50 px-3 py-2 text-sm text-orange-700">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    No image on the server yet. Upload the clipping above; until then this entry is not shown on the website.
                </p>
            @elseif ($editing && $item->image)
                <div class="mt-3">
                    <p class="text-xs font-medium text-gray-500 mb-1">Current Photo:</p>
                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="h-36 w-auto rounded-lg border object-cover shadow-sm">
                </div>
            @endif
        </div>

        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active)) class="h-4 w-4 text-[#0045B5]">
            <span class="text-gray-700">Show on the website</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-[#0045B5] text-white font-medium rounded-lg hover:bg-[#0045B5]/90 transition">
                {{ $editing ? 'Update Media Coverage' : 'Save Media Coverage' }}
            </button>
            <a href="{{ route('admin.media-coverage.index') }}"
               class="px-5 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
