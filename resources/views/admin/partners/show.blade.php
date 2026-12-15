@extends('layouts.admin')
@section('title', $partner->name)

@section('content')
<a href="{{ route('admin.partners.index') }}" class="text-blue-600 mb-4 inline-block">← Back to Partners</a>
<h2 class="text-2xl font-bold mb-4">{{ $partner->name }}</h2>

<div class="bg-white p-6 rounded shadow space-y-3">
    <p><strong>Badge:</strong> {{ $partner->badge }}</p>
    <p><strong>Description:</strong> {{ $partner->description }}</p>
    <p><strong>Supported Products:</strong></p>
    <ul class="list-disc pl-5">
        @foreach($partner->supported_products ?? [] as $product)
            <li>{{ $product }}</li>
        @endforeach
    </ul>
</div>
@endsection