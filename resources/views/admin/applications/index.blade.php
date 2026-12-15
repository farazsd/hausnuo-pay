@extends('layouts.admin')
@section('title', 'Job Applications')

@section('content')
<h2 class="text-2xl font-bold mb-6">Job Applications</h2>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Phone</th>
            <th class="p-3 text-left">Job</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($applications as $app)
        <tr class="border-t">
            <td class="p-3">{{ $app->name }}</td>
            <td class="p-3">{{ $app->email }}</td>
            <td class="p-3">{{ $app->phone }}</td>
            <td class="p-3">{{ $app->jobOpening->title ?? 'N/A' }}</td>
            <td class="p-3">{{ $app->status }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.applications.show', $app) }}" class="text-blue-600">View</a>
                <form action="{{ route('admin.applications.destroy', $app) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="p-3 text-center text-gray-500">No applications yet.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $applications->links() }}</div>
@endsection