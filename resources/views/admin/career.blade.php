@extends('admin.include.layout')

@section('title', 'Careers List')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Careers List</h1>
    <div class="overflow-x-auto bg-white shadow-md rounded border">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Cover</th>
                    <th class="px-4 py-2 border">Resume</th>
                    <th class="px-4 py-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($careers as $index => $enquiry)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border px-4 py-2">{{ $enquiry->name }}</td>
                        <td class="border px-4 py-2">{{ $enquiry->email }}</td>
                        <td class="border px-4 py-2">{{ $enquiry->phone }}</td>
                        <td class="border px-4 py-2">{{ $enquiry->cover }}</td>
                        <td class="border px-4 py-2">
                            @if ($enquiry->resume)
                                <a href="{{ asset($enquiry->resume) }}" target="_blank" rel="noopener" class="text-[#0045B5] hover:underline">View Resume</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="border px-4 py-2">
                            <form action="{{ route('career.delete', $enquiry->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this career application?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center px-4 py-6 text-gray-500">
                            No career applications found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
