@extends('layouts.admin')
@section('title', $loan->name)

@section('content')
<a href="{{ route('admin.loans.index') }}" class="text-blue-600 mb-4 inline-block">← Back to Loans</a>
<h2 class="text-2xl font-bold mb-4">{{ $loan->name }}</h2>

<div class="bg-white p-6 rounded shadow space-y-3">
    <p><strong>Tag:</strong> {{ $loan->tag }}</p>
    <p><strong>Description:</strong> {{ $loan->description }}</p>
    <p><strong>Max Limit:</strong> {{ $loan->max_limit }}</p>
    <p><strong>Starting APR:</strong> {{ $loan->starting_apr }}</p>
    <p><strong>Features:</strong></p>
    <ul class="list-disc pl-5">
        @foreach($loan->features ?? [] as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
</div>
@endsection