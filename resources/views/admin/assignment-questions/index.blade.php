@extends('layouts.admin')
@section('title', 'Assignment Questions')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Assignment Questions
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage, organize and update your assignment questions.
            </p>
        </div>

        <a href="{{ route('admin.assignment-questions.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold shadow-lg shadow-blue-200 transition duration-200">
            <span class="text-xl">+</span>
            Add New Question
        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl mb-6">
            <span class="text-xl">✓</span>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Questions Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Card Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 md:p-6 border-b border-gray-100">

            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    All Questions
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    View and manage all assignment questions.
                </p>
            </div>

            <div class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-semibold">
                Total: {{ $questions->total() }} Questions
            </div>

        </div>

        {{-- Responsive Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <!-- <th class="px-6 py-4 font-bold">Order</th> -->
                        <th class="px-6 py-4 font-bold">Question</th>
                        <th class="px-6 py-4 font-bold">Question Type</th>
                        <th class="px-6 py-4 font-bold">Required</th>
                        <th class="px-6 py-4 font-bold text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($questions as $question)

                        <tr class="hover:bg-blue-50/40 transition duration-200">

                            <!-- {{-- Order --}}
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center justify-center w-9 h-9 bg-gray-100 text-gray-700 rounded-lg font-bold">
                                    {{ $question->order }}
                                </span>
                            </td> -->

                            {{-- Question --}}
                            <td class="px-6 py-5">
                                <div class="font-semibold text-gray-800 max-w-md">
                                    {{ $question->question }}
                                </div>
                            </td>

                            {{-- Type --}}
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-purple-50 text-purple-700 font-semibold text-xs">
                                    {{ ucfirst($question->type) }}
                                </span>
                            </td>

                            {{-- Required --}}
                            <td class="px-6 py-5">
                                @if($question->is_required)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 text-green-700 font-semibold text-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Required
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 font-semibold text-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Optional
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- View --}}
                                    <a href="{{ route('admin.assignment-questions.show', $question) }}"
                                       title="View Question"
                                       class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.assignment-questions.edit', $question) }}"
                                       title="Edit Question"
                                       class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.assignment-questions.destroy', $question) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this question?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Delete Question"
                                                class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 flex items-center justify-center rounded-full bg-gray-100 mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>

                                    <h3 class="text-lg font-bold text-gray-700">
                                        No Questions Found
                                    </h3>

                                    <p class="text-gray-500 text-sm mt-1 mb-5">
                                        Start by adding your first assignment question.
                                    </p>

                                    <a href="{{ route('admin.assignment-questions.create') }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-semibold transition">
                                        + Add First Question
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($questions->hasPages())
            <div class="px-5 py-5 border-t border-gray-100 bg-gray-50">
                {{ $questions->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
