@extends('layouts.admin')
@section('title', 'Add FAQ')

@section('content')
<h2 class="text-2xl font-bold mb-4">Add FAQ</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.faqs.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    <div>
        <label class="block font-semibold mb-1">Question</label>
        <input type="text" name="question" value="{{ old('question') }}" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block font-semibold mb-1">Answer</label>
        <textarea name="answer" rows="4" class="w-full border p-2 rounded" required>{{ old('answer') }}</textarea>
    </div>
    <div>
        <label class="block font-semibold mb-1">Order</label>
        <input type="number" name="order" value="{{ old('order', 0) }}" class="w-full border p-2 rounded">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save FAQ</button>
    <a href="{{ route('admin.faqs.index') }}" class="ml-2 text-gray-600">Cancel</a>
</form>
@endsection