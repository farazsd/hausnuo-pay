@extends('layouts.admin')
@section('title', 'Assignment Answers')

@section('content')
<a href="{{ route('admin.applications.show', $application) }}" class="text-blue-600 mb-4 inline-block">← Back to Application</a>
<h2 class="text-2xl font-bold mb-4">Assignment: {{ $application->name }}</h2>

@if($submission && $submission->answers)
    <div class="bg-white p-6 rounded shadow space-y-4">
        @foreach($questions as $q)
            <div class="border-b pb-3">
                <p class="font-semibold">{{ $q->question }}</p>
                <p class="text-gray-700 mt-1">
                    @if(isset($submission->answers[$q->id . '_file']))
                        <a href="{{ asset('storage/' . $submission->answers[$q->id . '_file']) }}" target="_blank" class="text-blue-600">View File</a>
                    @else
                        {{ $submission->answers[$q->id] ?? 'Not answered' }}
                    @endif
                </p>
            </div>
        @endforeach
    </div>
@else
    <p class="text-gray-500">Assignment not submitted yet.</p>
@endif
@endsection