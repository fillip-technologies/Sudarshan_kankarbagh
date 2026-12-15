@extends('admin.include.layout')

@section('title', 'Facilities Homepage Images')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-2">
        <h2 class="text-2xl font-bold text-gray-800">Facilities Homepage Images</h2>
        <a href="{{ url('/#facilities') }}" target="_blank"
           class="px-4 py-2 bg-[#0045B5] text-white text-sm font-medium rounded-lg hover:bg-[#0045B5]/90 transition">
            View on Homepage <i class="fas fa-arrow-up-right-from-square ml-1 text-xs"></i>
        </a>
    </div>
    <p class="mb-6 text-sm text-gray-500">
        Update the photo shown for each facility in the <strong>Our Facilities</strong> carousel on the homepage. Facility detail pages keep their own banner photos.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach ($facilities as $facility)
            @php
                $slug = $facility['slug'];
                $override = $overrides->get($slug);
                $hasCustom = $override && $override->home_image && is_file(public_path($override->home_image));
                $imgPath = $hasCustom ? $override->home_image : $facility['home'];
                $imgExists = $imgPath && is_file(public_path($imgPath));
                $pos = $hasCustom ? ($override->home_pos ?: '50% 50%') : ($facility['home_pos'] ?? '50% 50%');
            @endphp

            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden flex flex-col">
                <div class="relative aspect-[3/4] bg-[#0045B5]">
                    @if ($imgExists)
                        <img src="{{ asset($imgPath) }}" alt="{{ $facility['title'] }}"
                             style="object-position: {{ $pos }}"
                             class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#0045B5] to-[#002a70]">
                            <i class="fas {{ $facility['icon'] }} text-6xl text-white/25"></i>
                        </div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>

                    <span class="absolute top-3 left-3 rounded-full px-2.5 py-0.5 text-xs font-semibold shadow {{ $hasCustom ? 'bg-yellow-400 text-[#0045B5]' : 'bg-white/90 text-gray-700' }}">
                        {{ $hasCustom ? 'Custom Image' : 'Default Image' }}
                    </span>

                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                        <span class="mb-2 block h-1 w-8 rounded-full bg-yellow-400"></span>
                        <h3 class="text-lg font-bold leading-snug">
                            <i class="fas {{ $facility['icon'] }} mr-1.5 text-yellow-300 text-sm"></i>{{ $facility['title'] }}
                        </h3>
                    </div>
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <form action="{{ route('admin.facilities-images.update', $slug) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Upload New Image</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required
                                   class="w-full text-xs border rounded-lg p-1.5 bg-gray-50">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Photo Crop Focus</label>
                            <select name="home_pos" class="w-full text-xs border rounded-lg p-2 bg-white">
                                <option value="50% 50%" @selected($pos === '50% 50%')>Center</option>
                                <option value="50% 20%" @selected($pos === '50% 20%')>Top (Faces)</option>
                                <option value="50% 80%" @selected($pos === '50% 80%')>Bottom</option>
                                <option value="15% 50%" @selected($pos === '15% 50%')>Left</option>
                                <option value="85% 50%" @selected($pos === '85% 50%')>Right</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full px-3 py-2 bg-[#0045B5] text-white text-xs font-semibold uppercase tracking-wide rounded-lg hover:bg-yellow-400 hover:text-[#0045B5] transition">
                            Update Image
                        </button>
                    </form>

                    @if ($hasCustom)
                        <form action="{{ route('admin.facilities-images.destroy', $slug) }}" method="POST"
                              onsubmit="return confirm('Reset {{ $facility['title'] }} back to the default homepage image?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full px-3 py-1.5 border border-gray-300 text-gray-600 text-xs font-medium rounded-lg hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition">
                                Reset to Default
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
