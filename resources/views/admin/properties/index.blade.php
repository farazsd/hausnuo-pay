@extends('layouts.admin')
@section('title', 'Properties')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Properties</h2>
    <a href="{{ route('admin.properties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add Property</a>
</div>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Category</th>
            <th class="p-3 text-left">City</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($properties as $property)
        <tr class="border-t">
            <td class="p-3">{{ $property->name }}</td>
            <td class="p-3">{{ $property->category }}</td>
            <td class="p-3">{{ $property->city }}</td>
            <td class="p-3">{{ $property->status }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.properties.show', $property) }}" class="text-gray-600">View</a>
                <a href="{{ route('admin.properties.edit', $property) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600" onclick="return confirm('Delete this property?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="p-3 text-center text-gray-500">No properties yet.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $properties->links() }}</div>
@endsection