@extends('layouts.admin')
@section('title', 'Loans')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Loans</h2>
    <a href="{{ route('admin.loans.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Loan
    </a>
</div>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Tag</th>
            <th class="p-3 text-left">Max Limit</th>
            <th class="p-3 text-left">APR</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($loans as $loan)
        <tr class="border-t">
            <td class="p-3">{{ $loan->name }}</td>
            <td class="p-3">{{ $loan->tag }}</td>
            <td class="p-3">{{ $loan->max_limit }}</td>
            <td class="p-3">{{ $loan->starting_apr }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.loans.show', $loan) }}" class="text-gray-600">View</a>
                <a href="{{ route('admin.loans.edit', $loan) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.loans.destroy', $loan) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600" onclick="return confirm('Delete this loan?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="p-3 text-center text-gray-500">No loans yet. Click "Add Loan" to create one.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $loans->links() }}</div>
@endsection