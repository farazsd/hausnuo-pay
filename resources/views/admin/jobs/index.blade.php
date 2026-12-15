@extends('layouts.admin')
@section('title', 'Job Openings')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Job Openings</h2>
    <a href="{{ route('admin.jobs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add Job</a>
</div>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Title</th>
            <th class="p-3 text-left">Department</th>
            <th class="p-3 text-left">State</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($jobs as $job)
        <tr class="border-t">
            <td class="p-3">{{ $job->title }}</td>
            <td class="p-3">{{ $job->department }}</td>
            <td class="p-3">{{ $job->state }}</td>
            <td class="p-3">{{ $job->is_active ? 'Active' : 'Inactive' }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.jobs.show', $job) }}" class="text-gray-600">View</a>
                <a href="{{ route('admin.jobs.edit', $job) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600" onclick="return confirm('Delete this job?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="p-3 text-center text-gray-500">No jobs yet.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $jobs->links() }}</div>
@endsection