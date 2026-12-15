@extends('layouts.admin')
@section('title', 'Add Loan')

@section('content')
<h2 class="text-2xl font-bold mb-4">Add Loan</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.loans.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    <div>
        <label class="block font-semibold mb-1">Loan Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block font-semibold mb-1">Tag</label>
        <input type="text" name="tag" value="{{ old('tag') }}" placeholder="e.g. Popular, Recommended" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block font-semibold mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full border p-2 rounded" required>{{ old('description') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">Max Limit</label>
            <input type="text" name="max_limit" value="{{ old('max_limit') }}" placeholder="Up to ₹5,00,000" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Starting APR</label>
            <input type="text" name="starting_apr" value="{{ old('starting_apr') }}" placeholder="From 12% p.a." class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div>
        <label class="block font-semibold mb-1">Features (one per line)</label>
        <textarea name="features" rows="4" class="w-full border p-2 rounded" placeholder="Disbursal in under 2 hours&#10;Minimal paperwork">{{ old('features') }}</textarea>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Loan</button>
    <a href="{{ route('admin.loans.index') }}" class="ml-2 text-gray-600">Cancel</a>
</form>
@endsection