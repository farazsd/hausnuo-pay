@extends('layouts.admin')
@section('title', 'Edit Partner')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Lending Partner</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.partners.update', $partner) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf @method('PUT')
    <div>
        <label class="block font-semibold mb-1">Partner Name</label>
        <input type="text" name="name" value="{{ old('name', $partner->name) }}" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block font-semibold mb-1">Badge</label>
        <input type="text" name="badge" value="{{ old('badge', $partner->badge) }}" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block font-semibold mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full border p-2 rounded" required>{{ old('description', $partner->description) }}</textarea>
    </div>
    <div>
        <label class="block font-semibold mb-1">Supported Products (one per line)</label>
        <textarea name="supported_products" rows="4" class="w-full border p-2 rounded">{{ old('supported_products', implode("\n", $partner->supported_products ?? [])) }}</textarea>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update Partner</button>
    <a href="{{ route('admin.partners.index') }}" class="ml-2 text-gray-600">Cancel</a>
</form>
@endsection