@extends('layouts.admin')
@section('title', 'Employee Onboarding')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Employee Onboarding
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Track employee onboarding progress and submitted information.
            </p>
        </div>

        <a href="{{ route('admin.applications.show', $application) }}"
           class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-100 font-semibold shadow-sm transition">
            ← Back to Application
        </a>

    </div>

    {{-- Employee Profile --}}
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-6 md:p-8 mb-7 shadow-lg shadow-indigo-100">

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">

            {{-- Avatar --}}
            <div class="w-16 h-16 rounded-2xl bg-white/20 border border-white/30 flex items-center justify-center text-2xl font-bold text-white">
                {{ strtoupper(substr($application->name, 0, 1)) }}
            </div>

            {{-- Employee Information --}}
            <div class="flex-1">
                <p class="text-indigo-100 text-sm font-medium mb-1">
                    Employee Onboarding
                </p>

                <h3 class="text-2xl font-bold text-white">
                    {{ $application->name }}
                </h3>

                <p class="text-indigo-100 text-sm mt-1">
                    {{ $application->email }}
                </p>
            </div>

            {{-- Status --}}
            <div>
                <!-- @if($submission && $submission->completed_tasks)
                    <span class="inline-flex items-center gap-2 bg-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold">
                        <span class="w-2 h-2 bg-green-300 rounded-full"></span>
                        Onboarding In Progress
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 bg-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold">
                        <span class="w-2 h-2 bg-yellow-300 rounded-full"></span>
                        Not Started
                    </span>
                @endif -->
            </div>

        </div>

    </div>

    {{-- Onboarding Tasks --}}
    @if($submission && $submission->completed_tasks)

        @php
            $completedTasks = collect($tasks)->filter(function($task) use ($submission) {
                return !empty($submission->completed_tasks[$task->id]['value']);
            })->count();

            $totalTasks = count($tasks);

            $progress = $totalTasks > 0
                ? round(($completedTasks / $totalTasks) * 100)
                : 0;
        @endphp

        {{-- Progress Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-7">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

                <div>
                    <h3 class="text-lg font-bold text-gray-800">
                        Onboarding Progress
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Employee task completion overview.
                    </p>
                </div>

                <span class="text-2xl font-bold text-indigo-600">
                    {{ $progress }}%
                </span>

            </div>

            {{-- Progress Bar --}}
            <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full transition-all duration-500"
                     style="width: {{ $progress }}%">
                </div>
            </div>

            <div class="flex justify-between items-center mt-4 text-sm">

                <span class="text-gray-500">
                    {{ $completedTasks }} of {{ $totalTasks }} tasks completed
                </span>

                <span class="font-semibold {{ $progress == 100 ? 'text-green-600' : 'text-indigo-600' }}">
                    {{ $totalTasks - $completedTasks }} Remaining
                </span>

            </div>

        </div>

        {{-- Task List Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            {{-- Card Header --}}
            <div class="p-5 md:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h3 class="text-lg font-bold text-gray-800">
                        Submitted Onboarding Tasks
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Review employee responses and uploaded documents.
                    </p>
                </div>

                <span class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-bold">
                    {{ $totalTasks }} Total Tasks
                </span>

            </div>

            {{-- Task List --}}
            <div class="divide-y divide-gray-100">

                @forelse($tasks as $index => $task)

                    @php
                        $completed = $submission->completed_tasks[$task->id] ?? null;
                        $isCompleted = !empty($completed['value'] ?? null);

                        $typeLabels = [
                            'document' => 'Document Upload',
                            'form' => 'Form / Text Area',
                            'text' => 'Short Text',
                            'checkbox' => 'Checkbox Confirmation',
                        ];

                        $typeStyles = [
                            'document' => 'bg-blue-50 text-blue-700',
                            'form' => 'bg-purple-50 text-purple-700',
                            'text' => 'bg-indigo-50 text-indigo-700',
                            'checkbox' => 'bg-orange-50 text-orange-700',
                        ];
                    @endphp

                    <div class="p-5 md:p-6 hover:bg-gray-50/70 transition">

                        <div class="flex flex-col md:flex-row md:items-start gap-4">

                            {{-- Number --}}
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 font-bold
                                {{ $isCompleted ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">

                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}

                            </div>

                            {{-- Task Information --}}
                            <div class="flex-1 min-w-0">

                                <div class="flex flex-wrap items-center gap-2 mb-2">

                                    <h4 class="font-bold text-gray-800 text-base">
                                        {{ $task->title }}
                                    </h4>

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $typeStyles[$task->type] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $typeLabels[$task->type] ?? ucfirst($task->type) }}
                                    </span>

                                </div>

                                @if($task->description)
                                    <p class="text-sm text-gray-500 mb-3">
                                        {{ $task->description }}
                                    </p>
                                @endif

                                {{-- Submitted Value --}}
                                @if($isCompleted)

                                    <div class="mt-3 bg-green-50/70 border border-green-100 rounded-xl p-4">

                                        @if($task->type === 'document')

                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                                <div class="flex items-center gap-3">

                                                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">

                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3v5h5"/>
                                                        </svg>

                                                    </div>

                                                    <div>
                                                        <p class="text-sm font-bold text-gray-800">
                                                            Document Submitted
                                                        </p>

                                                        <p class="text-xs text-gray-500">
                                                            Employee uploaded a document.
                                                        </p>
                                                    </div>

                                                </div>

                                                <a href="{{ asset('storage/' . $completed['value']) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition">

                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>

                                                    View Document
                                                </a>

                                            </div>

                                        @else

                                            <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-2">
                                                Employee Response
                                            </p>

                                            <p class="text-sm text-gray-700 whitespace-pre-wrap break-words">
                                                {{ $completed['value'] }}
                                            </p>

                                        @endif

                                        {{-- Completion Date --}}
                                        @if(!empty($completed['completed_at']))
                                            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-green-100 text-xs text-gray-500">

                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                </svg>

                                                Completed on:
                                                <span class="font-semibold text-gray-700">
                                                    {{ \Carbon\Carbon::parse($completed['completed_at'])->format('d M Y, h:i A') }}
                                                </span>

                                            </div>
                                        @endif

                                    </div>

                                @else

                                    <div class="flex items-center gap-2 mt-3 text-sm text-gray-400">

                                        <span class="w-2 h-2 bg-gray-400 rounded-full"></span>

                                        No submission received yet.

                                    </div>

                                @endif

                            </div>

                            {{-- Status --}}
                            <div class="flex-shrink-0">

                                @if($isCompleted)

                                    <span class="inline-flex items-center gap-2 px-3 py-2 bg-green-50 text-green-700 rounded-full text-xs font-bold">
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                        Completed
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 text-gray-600 rounded-full text-xs font-bold">
                                        <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                        Pending
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="py-16 text-center">

                        <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">

                            <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>

                        </div>

                        <h3 class="text-lg font-bold text-gray-700">
                            No Tasks Available
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            No onboarding tasks have been configured yet.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    @else

        {{-- Not Started State --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 md:p-16 text-center">

            <div class="w-20 h-20 bg-yellow-50 rounded-2xl flex items-center justify-center mx-auto mb-5">

                <svg class="w-10 h-10 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

            </div>

            <h3 class="text-xl font-bold text-gray-800 mb-2">
                Onboarding Not Started Yet
            </h3>

            <p class="text-gray-500 text-sm max-w-md mx-auto leading-relaxed">
                {{ $application->name }} has not submitted any onboarding information yet.
                Once the employee starts onboarding, their completed tasks and documents will appear here.
            </p>

            <div class="mt-6">
                <a href="{{ route('admin.applications.show', $application) }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition shadow-lg shadow-indigo-100">
                    ← Back to Application
                </a>
            </div>

        </div>

    @endif

</div>

@endsection
