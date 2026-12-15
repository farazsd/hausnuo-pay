@extends('layouts.admin')
@section('title', 'Add Job')

@section('content')
<h2 class="text-2xl font-bold mb-4">Add Job Opening</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.jobs.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    <div>
        <label class="block font-semibold mb-1">Job Title</label>
        <input type="text" name="title" value="{{ old('title') }}" class="w-full border p-2 rounded" required>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">Department</label>
            <select name="department" class="w-full border p-2 rounded" required>
                <option value="">Select Department</option>
                <option value="Sales">Sales</option>
                <option value="HR">HR</option>
                <option value="Operations">Operations</option>
                <option value="Finance">Finance</option>
                <option value="IT">IT</option>
            </select>
        </div>
        <div>
            <label class="block font-semibold mb-1">Designation</label>
            <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Sales Manager" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">State</label>
            <input type="text" name="state" value="{{ old('state') }}" placeholder="e.g. Telangana" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">District / City</label>
            <input type="text" name="district" value="{{ old('district') }}" placeholder="e.g. Hyderabad" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div>
        <label class="block font-semibold mb-1">Description</label>
        <textarea name="description" rows="4" class="w-full border p-2 rounded">{{ old('description') }}</textarea>
    </div>
    <div>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" checked class="rounded">
            <span>Active (visible on careers page)</span>
        </label>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Job</button>
    <a href="{{ route('admin.jobs.index') }}" class="ml-2 text-gray-600">Cancel</a>
</form>
@endsection