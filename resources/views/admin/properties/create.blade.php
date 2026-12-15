@extends('layouts.admin')
@section('title', 'Add Property')

@section('content')
<h2 class="text-2xl font-bold mb-4">Add Property</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.properties.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    <div>
        <label class="block font-semibold mb-1">Property Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="w-full border p-2 rounded" required>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">Status</label>
            <input type="text" name="status" value="{{ old('status') }}" placeholder="e.g. Ready for Move-in" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Category</label>
            <input type="text" name="category" value="{{ old('category') }}" placeholder="e.g. Residential, Commercial" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">City</label>
            <input type="text" name="city" value="{{ old('city') }}" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Location</label>
            <input type="text" name="location" value="{{ old('location') }}" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div>
        <label class="block font-semibold mb-1">Highlight</label>
        <input type="text" name="highlight" value="{{ old('highlight') }}" placeholder="e.g. 240 Premium 2 & 3 BHK Apartments" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block font-semibold mb-1">Features (one per line)</label>
        <textarea name="features" rows="4" class="w-full border p-2 rounded" placeholder="100% Digital Rent Pay&#10;24/7 Security & Clubhouse">{{ old('features') }}</textarea>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Property</button>
    <a href="{{ route('admin.properties.index') }}" class="ml-2 text-gray-600">Cancel</a>
</form>
@endsection