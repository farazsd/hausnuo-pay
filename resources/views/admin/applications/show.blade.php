@extends('layouts.admin')
@section('title', 'Application Details')

@section('content')
<a href="{{ route('admin.applications.index') }}" class="text-blue-600 mb-4 inline-block">← Back to Applications</a>
<h2 class="text-2xl font-bold mb-4">{{ $application->name }}</h2>

<div class="bg-white p-6 rounded shadow space-y-3">
    <p><strong>Job:</strong> {{ $application->jobOpening->title ?? 'N/A' }}</p>
    <p><strong>Email:</strong> {{ $application->email }}</p>
    <p><strong>Phone:</strong> {{ $application->phone }}</p>
    <p><strong>Qualification:</strong> {{ $application->qualification }}</p>
    <p><strong>Current CTC:</strong> {{ $application->current_ctc }}</p>
    <p><strong>Expected CTC:</strong> {{ $application->expected_ctc }}</p>
    <p><strong>Two-Wheeler:</strong> {{ $application->has_two_wheeler ? 'Yes' : 'No' }}</p>
    <p><strong>Driving License:</strong> {{ $application->has_driving_license ? 'Yes' : 'No' }}</p>
    <p><strong>Status:</strong> {{ $application->status }}</p>
    @if($application->resume_path)
        <p><strong>Resume:</strong> <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank" class="text-blue-600">Download</a></p>
    @endif
    @if($application->photo_path)
        <p><strong>Photo:</strong> <a href="{{ asset('storage/' . $application->photo_path) }}" target="_blank" class="text-blue-600">View</a></p>
    @endif
</div>
@endsection