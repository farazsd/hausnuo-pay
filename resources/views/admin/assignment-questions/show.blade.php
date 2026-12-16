@extends('layouts.admin')
@section('title', 'Question Details')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Question Details
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View complete information about this assignment question.
            </p>
        </div>

        <div class="flex items-center gap-3">

            <a href="{{ route('admin.assignment-questions.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-gray-100 font-semibold transition shadow-sm">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>

                Back
            </a>

            <a href="{{ route('admin.assignment-questions.edit', $assignmentQuestion) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-lg shadow-blue-200 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>

                Edit Question
            </a>

        </div>

    </div>


    {{-- Main Details Card --}}
    <div class="max-w-5xl">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- Card Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-7 md:px-8">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="text-xl md:text-2xl font-bold text-white">
                            Assignment Question
                        </h3>

                        <p class="text-blue-100 text-sm mt-1">
                            Question information and configuration
                        </p>
                    </div>

                </div>

            </div>


            {{-- Question Content --}}
            <div class="p-6 md:p-8 space-y-7">

                {{-- Question --}}
                <div>
                    <div class="flex items-center gap-2 mb-3">

                        <span class="w-1 h-6 bg-blue-600 rounded-full"></span>

                        <h4 class="text-sm font-bold uppercase tracking-wider text-gray-500">
                            Question
                        </h4>

                    </div>

                    <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-5">

                        <p class="text-lg md:text-xl font-semibold text-gray-800 leading-relaxed">
                            {{ $assignmentQuestion->question }}
                        </p>

                    </div>
                </div>


                {{-- Description --}}
                <div>
                    <div class="flex items-center gap-2 mb-3">

                        <span class="w-1 h-6 bg-indigo-500 rounded-full"></span>

                        <h4 class="text-sm font-bold uppercase tracking-wider text-gray-500">
                            Description
                        </h4>

                    </div>

                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5">

                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ $assignmentQuestion->description ?: 'No description available.' }}
                        </p>

                    </div>
                </div>


                {{-- Information Grid --}}
                <div>

                    <div class="flex items-center gap-2 mb-4">

                        <span class="w-1 h-6 bg-purple-500 rounded-full"></span>

                        <h4 class="text-sm font-bold uppercase tracking-wider text-gray-500">
                            Question Settings
                        </h4>

                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">


                        {{-- Type --}}
                        <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition">

                            <div class="flex items-center gap-3 mb-3">

                                <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/>
                                    </svg>

                                </div>

                                <span class="text-sm text-gray-500 font-medium">
                                    Question Type
                                </span>

                            </div>

                            <span class="inline-flex px-3 py-1.5 rounded-full bg-purple-50 text-purple-700 text-sm font-bold">
                                {{ ucfirst($assignmentQuestion->type) }}
                            </span>

                        </div>


                        {{-- Order --}}
                        <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition">

                            <div class="flex items-center gap-3 mb-3">

                                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>

                                </div>

                                <span class="text-sm text-gray-500 font-medium">
                                    Display Order
                                </span>

                            </div>

                            <p class="text-2xl font-bold text-gray-800">
                                #{{ $assignmentQuestion->order }}
                            </p>

                        </div>


                        {{-- Required --}}
                        <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition">

                            <div class="flex items-center gap-3 mb-3">

                                <div class="w-10 h-10 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>

                                </div>

                                <span class="text-sm text-gray-500 font-medium">
                                    Required Status
                                </span>

                            </div>

                            @if($assignmentQuestion->is_required)

                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-sm font-bold">

                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>

                                    Required

                                </span>

                            @else

                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 text-sm font-bold">

                                    <span class="w-2 h-2 rounded-full bg-gray-400"></span>

                                    Optional

                                </span>

                            @endif

                        </div>


                    </div>

                </div>

            </div>


            {{-- Footer --}}
            <div class="px-6 md:px-8 py-5 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3">

                <p class="text-sm text-gray-500">
                    Assignment Question Details
                </p>

                <a href="{{ route('admin.assignment-questions.index') }}"
                   class="text-blue-600 hover:text-blue-800 font-semibold text-sm transition">

                    ← Back to All Questions

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
