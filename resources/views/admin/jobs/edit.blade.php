@extends('layouts.admin')
@section('title', 'Edit Job')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Job Opening</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.jobs.update', $job) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf @method('PUT')
    <div>
        <label class="block font-semibold mb-1">Job Title</label>
        <input type="text" name="title" value="{{ old('title', $job->title) }}" class="w-full border p-2 rounded" required>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">Department</label>
            <select name="department" class="w-full border p-2 rounded" required>
                @foreach(['Sales', 'HR', 'Operations', 'Finance', 'IT'] as $dept)
                    <option value="{{ $dept }}" {{ $job->department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-semibold mb-1">Designation</label>
            <input type="text" name="designation" value="{{ old('designation', $job->designation) }}" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">State</label>
            <input type="text" name="state" value="{{ old('state', $job->state) }}" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">District / City</label>
            <input type="text" name="district" value="{{ old('district', $job->district) }}" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div>
        <label class="block font-semibold mb-1">Description</label>
        <textarea name="description" rows="4" class="w-full border p-2 rounded">{{ old('description', $job->description) }}</textarea>
    </div>
    <div>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ $job->is_active ? 'checked' : '' }} class="rounded">
            <span>Active (visible on careers page)</span>
        </label>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update Job</button>
    <a href="{{ route('admin.jobs.index') }}" class="ml-2 text-gray-600">Cancel</a>
</form>
@endsection