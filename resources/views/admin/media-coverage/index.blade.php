@extends('admin.include.layout')

@section('title', 'Media Coverage')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-2">
        <h2 class="text-2xl font-bold text-gray-800">Manage Media Coverage</h2>
        <a href="{{ route('admin.media-coverage.create') }}"
           class="px-4 py-2 bg-[#0045B5] text-white text-sm font-medium rounded-lg hover:bg-[#0045B5]/90 transition">
            + Add Media Coverage
        </a>
    </div>
    <p class="mb-6 text-sm text-gray-500">
        Newspaper clippings, press mentions, and media photos shown on the
        <a href="{{ url('/#media-coverage') }}" target="_blank" class="text-[#0045B5] underline">Homepage (before Gallery)</a>
        and on the <a href="{{ route('media-coverage') }}" target="_blank" class="text-[#0045B5] underline">Media Coverage page</a>.
    </p>

    @if ($items->isEmpty())
        <div class="bg-white rounded-lg shadow p-10 text-center text-gray-500">
            <i class="fas fa-newspaper text-4xl text-gray-300 mb-3"></i>
            <p class="font-medium text-gray-700">No media coverage items added yet.</p>
            <p class="text-sm mt-1">Click "+ Add Media Coverage" to upload newspaper clippings or media photos.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($items as $item)
                <div class="bg-white shadow rounded-xl overflow-hidden flex flex-col border border-gray-100">
                    <div class="relative h-48 bg-gray-100">
                        @if ($item->image && is_file(public_path($item->image)))
                            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="h-full w-full object-cover object-top">
                        @else
                            {{-- entry added without its photo (e.g. on the live site): not shown on the website until an image is uploaded --}}
                            <a href="{{ route('admin.media-coverage.edit', $item) }}"
                               class="flex h-full w-full flex-col items-center justify-center gap-2 border-2 border-dashed border-orange-300 bg-orange-50 text-orange-600 hover:bg-orange-100">
                                <i class="fas fa-cloud-upload-alt text-3xl"></i>
                                <span class="text-sm font-semibold">Image needed</span>
                                <span class="text-xs text-orange-500">Click to upload the clipping</span>
                            </a>
                        @endif
                        <span class="absolute top-2 left-2 rounded px-2 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                            {{ $item->is_active ? 'Shown' : 'Hidden' }}
                        </span>
                        <span class="absolute top-2 right-2 rounded bg-black/60 px-2 py-0.5 text-xs text-white">
                            Order: {{ $item->sort_order }}
                        </span>
                    </div>

                    <div class="p-4 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs text-gray-500 mb-1">
                            <span class="font-semibold text-[#0045B5] truncate">{{ $item->media_name ?: 'Media Coverage' }}</span>
                            @if ($item->published_date)
                                <span class="shrink-0">{{ $item->published_date->format('d M Y') }}</span>
                            @endif
                        </div>

                        <h3 class="text-base font-semibold text-gray-800 line-clamp-2">{{ $item->title }}</h3>

                        @if ($item->description)
                            <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $item->description }}</p>
                        @endif

                        @if ($item->link)
                            <a href="{{ $item->link }}" target="_blank" rel="noopener"
                               class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-[#0045B5] hover:underline">
                                <i class="fas fa-external-link-alt"></i> Article Link
                            </a>
                        @endif

                        <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-100">
                            <a href="{{ route('admin.media-coverage.edit', $item) }}"
                               class="px-3 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600 transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.media-coverage.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Delete this media coverage item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
