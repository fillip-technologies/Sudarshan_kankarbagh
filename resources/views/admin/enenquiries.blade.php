@extends('admin.include.layout')

@section('title', 'Enquiries')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Enquiries List</h1>

   
    <button onclick="exportToExcel()" 
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 mb-4">
        Export Data to Excel
    </button>

    <table id="enquiryTable" class="w-full bg-white shadow-md rounded border">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Student Name</th>
                <th class="px-4 py-2 border">Mobile</th>
                <th class="px-4 py-2 border">Father's Name</th>
                <th class="px-4 py-2 border">Mother's Name</th>
                <th class="px-4 py-2 border">Class</th>
                <th class="px-4 py-2 border">Location</th>
                <th class="px-4 py-2 border">Message</th>
                <th class="px-4 py-2 border">Submitted At</th>
                <th class="px-4 py-2 border">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enquiries as $index => $enquiry)
                <tr>
                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->student_name }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->mobile_number }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->father_name }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->mother_name }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->class }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->current_location }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->message }}</td>
                    <td class="border px-4 py-2 text-sm text-gray-500">{{ $enquiry->created_at->format('d M, Y H:i') }}</td>
                     <!-- DELETE BUTTON -->
                    <td class="border px-4 py-2">
                        <form action="{{ route('enquiry.delete', $enquiry->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Are you sure want to delete this enquiry?')"
                                class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center px-4 py-6 text-gray-500">
                        No enquiries found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- JS for Excel Export --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportToExcel() {
    // Get the table
    var table = document.getElementById("enquiryTable");

    // Convert HTML table to Excel sheet
    var wb = XLSX.utils.table_to_book(table, { sheet: "Enquiries" });

    // Download Excel file
    XLSX.writeFile(wb, "enquiries_data.xlsx");
}
</script>
@endsection
