@extends('layouts.admin')
@section('title', $job->title)

@section('content')
<a href="{{ route('admin.jobs.index') }}" class="text-blue-600 mb-4 inline-block">← Back to Jobs</a>
<h2 class="text-2xl font-bold mb-4">{{ $job->title }}</h2>

<div class="bg-white p-6 rounded shadow space-y-3">
    <p><strong>Department:</strong> {{ $job->department }}</p>
    <p><strong>Designation:</strong> {{ $job->designation }}</p>
    <p><strong>State:</strong> {{ $job->state }}</p>
    <p><strong>District:</strong> {{ $job->district }}</p>
    <p><strong>Description:</strong> {{ $job->description }}</p>
    <p><strong>Status:</strong> {{ $job->is_active ? 'Active' : 'Inactive' }}</p>
</div>
@endsection