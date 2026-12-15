@extends('layouts.admin')
@section('title', 'Lending Partners')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Lending Partners</h2>
    <a href="{{ route('admin.partners.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add Partner</a>
</div>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Badge</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($partners as $partner)
        <tr class="border-t">
            <td class="p-3">{{ $partner->name }}</td>
            <td class="p-3">{{ $partner->badge }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.partners.show', $partner) }}" class="text-gray-600">View</a>
                <a href="{{ route('admin.partners.edit', $partner) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600" onclick="return confirm('Delete this partner?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="p-3 text-center text-gray-500">No partners yet.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $partners->links() }}</div>
@endsection