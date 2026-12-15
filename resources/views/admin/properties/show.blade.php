@extends('layouts.admin')
@section('title', $property->name)

@section('content')
<a href="{{ route('admin.properties.index') }}" class="text-blue-600 mb-4 inline-block">← Back to Properties</a>
<h2 class="text-2xl font-bold mb-4">{{ $property->name }}</h2>

<div class="bg-white p-6 rounded shadow space-y-3">
    <p><strong>Status:</strong> {{ $property->status }}</p>
    <p><strong>Category:</strong> {{ $property->category }}</p>
    <p><strong>City:</strong> {{ $property->city }}</p>
    <p><strong>Location:</strong> {{ $property->location }}</p>
    <p><strong>Highlight:</strong> {{ $property->highlight }}</p>
    <p><strong>Features:</strong></p>
    <ul class="list-disc pl-5">
        @foreach($property->features ?? [] as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
</div>
@endsection