@extends('layouts.admin')
@section('title', 'Application Details')

@section('content')
<div class="max-w-5xl mx-auto space-y-4 pb-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <a href="{{ route('admin.applications.index') }}"
               class="text-xs text-blue-600 hover:text-blue-800">
                ← Back to Applications
            </a>
            <h2 class="text-xl font-bold text-gray-800 mt-1">Application Details</h2>
            <p class="text-xs text-gray-500">Applicant information and documents</p>
        </div>

        <span class="px-3 py-1 rounded-full text-xs font-semibold
            {{ strtolower($application->status ?? 'new') === 'approved' ? 'bg-green-100 text-green-700' :
            (strtolower($application->status ?? 'new') === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
            {{ ucfirst($application->status ?? 'new') }}
        </span>
    </div>
{{-- Assignment Section --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-bold text-gray-800">Assignment</h3>

        @if($application->assignmentSubmission && $application->assignmentSubmission->submitted_at)
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                Submitted
            </span>
        @elseif($application->assignmentSubmission)
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                Sent
            </span>
        @else
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                Not Sent
            </span>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-3 text-sm">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-3 text-sm">{{ session('error') }}</div>
    @endif

    @if($application->assignmentSubmission && $application->assignmentSubmission->submitted_at)
        {{-- Assignment submitted - show View Answers button --}}
        <div class="flex items-center justify-between bg-green-50 rounded-lg p-3">
            <div>
                <p class="text-sm font-semibold text-green-800">Assignment Submitted</p>
                <p class="text-xs text-green-600">
                    Submitted on {{ $application->assignmentSubmission->submitted_at->format('d M Y, h:i A') }}
                </p>
            </div>
            <a href="{{ route('admin.applications.view-assignment', $application) }}"
               class="bg-green-600 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-green-700">
                View Answers →
            </a>
        </div>
    @elseif($application->assignmentSubmission)
        {{-- Assignment sent but not submitted --}}
        <div class="bg-yellow-50 rounded-lg p-3">
            <p class="text-sm font-semibold text-yellow-800">Assignment Link Sent</p>
            <p class="text-xs text-yellow-600">
                Sent on {{ $application->assignmentSubmission->created_at->format('d M Y, h:i A') }}
                · Expires: {{ $application->assignmentSubmission->token_expires_at?->format('d M Y') }}
            </p>
            <form action="{{ route('admin.applications.send-assignment', $application) }}" method="POST" class="mt-3">
                @csrf
                <button class="text-xs text-yellow-700 underline hover:text-yellow-900">
                    Resend Assignment Link
                </button>
            </form>
        </div>
    @else
        {{-- Assignment not sent yet --}}
        <form action="{{ route('admin.applications.send-assignment', $application) }}" method="POST">
            @csrf
            <p class="text-xs text-gray-500 mb-3">
                Send an assignment link to the candidate's email. They will receive a magic link to complete the assignment.
            </p>
            <button type="submit"
                    class="bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
                📧 Send Assignment Link
            </button>
        </form>
    @endif
</div>

{{-- Hiring Decision --}}
@if(in_array($application->status, ['assignment_submitted', 'screening']))
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
    <h3 class="text-sm font-bold text-gray-800 mb-3">Hiring Decision</h3>
    <div class="flex gap-3">
        <form action="{{ route('admin.applications.hire', $application) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit"
                    class="w-full bg-green-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-green-700 transition"
                    onclick="return confirm('Hire this candidate and start onboarding?')">
                ✅ Hire & Start Onboarding
            </button>
        </form>
        <form action="{{ route('admin.applications.reject', $application) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit"
                    class="w-full bg-red-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-red-700 transition"
                    onclick="return confirm('Reject this candidate?')">
                ❌ Reject
            </button>
        </form>
    </div>
</div>
@endif
    {{-- Applicant Header --}}
    <div class="bg-gradient-to-r from-slate-800 to-blue-900 rounded-xl p-4 text-white flex items-center gap-4">

        <div class="w-14 h-14 rounded-xl bg-white/20 flex items-center justify-center text-xl font-bold overflow-hidden shrink-0">
            @if($application->photo_path)
                <img src="{{ asset('storage/' . $application->photo_path) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $application->name }}">
            @else
                {{ strtoupper(substr($application->name, 0, 1)) }}
            @endif
        </div>

        <div class="min-w-0">
            <h3 class="text-lg font-bold">{{ $application->name }}</h3>
            <p class="text-xs text-blue-100">
                {{ $application->jobOpening->title ?? 'Job Position Not Available' }}
            </p>
            <p class="text-xs text-blue-100 mt-1 break-all">
                {{ $application->email }} | {{ $application->phone }}
            </p>
        </div>
    </div>
{{-- Onboarding Section --}}
@if($application->onboardingSubmission)
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-bold text-gray-800">Onboarding</h3>
        @if($application->onboardingSubmission->completed_at)
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Completed</span>
        @else
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">In Progress</span>
        @endif
    </div>

    @if($application->onboardingSubmission->completed_at)
        <div class="flex items-center justify-between bg-green-50 rounded-lg p-3">
            <div>
                <p class="text-sm font-semibold text-green-800">Onboarding Completed</p>
                <p class="text-xs text-green-600">
                    Completed on {{ $application->onboardingSubmission->completed_at->format('d M Y, h:i A') }}
                </p>
            </div>
            <a href="{{ route('admin.applications.view-onboarding', $application) }}"
               class="bg-green-600 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-green-700">
                View Details →
            </a>
        </div>
    @else
        <p class="text-xs text-gray-500">
            Onboarding link sent. Waiting for candidate to complete tasks.
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Expires: {{ $application->onboardingSubmission->token_expires_at?->format('d M Y') }}
        </p>
    @endif
</div>
@endif
<!-- @if($application->onboardingSubmission)
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-bold text-gray-800">Onboarding</h3>
        @if($application->onboardingSubmission->completed_at)
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Completed</span>
        @else
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">In Progress</span>
        @endif
    </div>

    @if($application->onboardingSubmission->completed_at)
        <p class="text-sm text-green-700">
            Completed on {{ $application->onboardingSubmission->completed_at->format('d M Y, h:i A') }}
        </p>
    @else
        <p class="text-xs text-gray-500">
            Onboarding link sent. Waiting for candidate to complete tasks.
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Expires: {{ $application->onboardingSubmission->token_expires_at?->format('d M Y') }}
        </p>
    @endif
</div>
@endif -->

    {{-- Personal Information --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-bold text-gray-800 mb-3">Personal Information</h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                'Full Name' => $application->name,
                'Email' => $application->email,
                'Phone' => $application->phone,
                'Qualification' => $application->qualification,
            ] as $label => $value)
                <div class="min-w-0">
                    <p class="text-[11px] text-gray-400 font-medium">{{ $label }}</p>
                    <p class="text-sm font-semibold text-gray-700 break-words mt-1">
                        {{ $value ?: '—' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Employment Details --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-bold text-gray-800 mb-3">Employment Details</h3>

        <div class="grid grid-cols-2 gap-3">
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-[11px] text-gray-400">Current CTC</p>
                <p class="text-base font-bold text-gray-800 mt-1">
                    {{ $application->current_ctc ?: '—' }}
                </p>
            </div>

            <div class="bg-blue-50 rounded-lg p-3">
                <p class="text-[11px] text-blue-500">Expected CTC</p>
                <p class="text-base font-bold text-blue-700 mt-1">
                    {{ $application->expected_ctc ?: '—' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Additional Information --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-bold text-gray-800 mb-3">Additional Information</h3>

        <div class="grid grid-cols-2 gap-3">

            <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3 gap-2">
                <span class="text-xs font-medium text-gray-700">Two-Wheeler</span>
                <span class="text-xs font-semibold {{ $application->has_two_wheeler ? 'text-green-600' : 'text-red-500' }}">
                    {{ $application->has_two_wheeler ? 'Yes' : 'No' }}
                </span>
            </div>

            <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3 gap-2">
                <span class="text-xs font-medium text-gray-700">Driving License</span>
                <span class="text-xs font-semibold {{ $application->has_driving_license ? 'text-green-600' : 'text-red-500' }}">
                    {{ $application->has_driving_license ? 'Yes' : 'No' }}
                </span>
            </div>

        </div>
    </div>

    {{-- Documents --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-bold text-gray-800 mb-3">Documents</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

            <div class="flex items-center justify-between gap-3 border border-gray-100 rounded-lg p-3">
                <div>
                    <p class="text-sm font-semibold text-gray-700">Resume / CV</p>
                    <p class="text-[11px] text-gray-400">
                        {{ $application->resume_path ? 'Document uploaded' : 'Not uploaded' }}
                    </p>
                </div>

                @if($application->resume_path)
                    <a href="{{ asset('storage/' . $application->resume_path) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-xs font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">
                        View →
                    </a>
                @endif
            </div>

            <div class="flex items-center justify-between gap-3 border border-gray-100 rounded-lg p-3">
                <div>
                    <p class="text-sm font-semibold text-gray-700">Applicant Photo</p>
                    <p class="text-[11px] text-gray-400">
                        {{ $application->photo_path ? 'Photo uploaded' : 'Not uploaded' }}
                    </p>
                </div>

                @if($application->photo_path)
                    <a href="{{ asset('storage/' . $application->photo_path) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-xs font-semibold text-purple-600 hover:text-purple-800 whitespace-nowrap">
                        View →
                    </a>
                @endif
            </div>

        </div>
    </div>

</div>
@endsection
