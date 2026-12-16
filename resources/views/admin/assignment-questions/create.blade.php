@extends('layouts.admin')
@section('title', 'Add Question')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Add Assignment Question
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Create a new question for your assignment form.
            </p>
        </div>

        <a href="{{ route('admin.assignment-questions.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-100 font-semibold shadow-sm transition">

            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>

            Back to Questions
        </a>

    </div>


    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-6">

            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>

                <h4 class="font-bold text-red-700">
                    Please fix the following errors:
                </h4>
            </div>

            <ul class="list-disc pl-8 text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- Main Form Card --}}
    <div class="max-w-5xl bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Card Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 md:px-8">

            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">

                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>

                </div>

                <div>
                    <h3 class="text-xl font-bold text-white">
                        Question Information
                    </h3>
                    <p class="text-blue-100 text-sm mt-1">
                        Fill in the details below to create a question.
                    </p>
                </div>

            </div>

        </div>


        {{-- Form --}}
        <form action="{{ route('admin.assignment-questions.store') }}" method="POST" class="p-6 md:p-8 space-y-7">
            @csrf

            {{-- Question --}}
            <div>

                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Question <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="question"
                    value="{{ old('question') }}"
                    placeholder="Enter your assignment question..."
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700"
                >

                @error('question')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

            </div>


            {{-- Description --}}
            <div>

                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Description
                    <span class="text-gray-400 font-normal">(Optional)</span>
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Provide additional information about this question..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700 resize-y"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

            </div>


            {{-- Type and Order --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Question Type <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="type"
                        id="questionType"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700"
                    >

                        <option value="text" {{ old('type', 'text') == 'text' ? 'selected' : '' }}>
                            Short Text
                        </option>

                        <option value="textarea" {{ old('type') == 'textarea' ? 'selected' : '' }}>
                            Long Text
                        </option>

                        <option value="file" {{ old('type') == 'file' ? 'selected' : '' }}>
                            File Upload
                        </option>

                        <option value="choice" {{ old('type') == 'choice' ? 'selected' : '' }}>
                            Dropdown Choice
                        </option>

                    </select>

                    @error('type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>


                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Display Order
                    </label>

                    <input
                        type="number"
                        name="order"
                        value="{{ old('order', 0) }}"
                        min="0"
                        placeholder="0"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700"
                    >

                    @error('order')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>

            </div>


            {{-- Choice Options --}}
            <div id="optionsSection" class="{{ old('type', 'text') == 'choice' ? '' : 'hidden' }}">

                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Dropdown Options
                    <span class="text-gray-400 font-normal">(One option per line)</span>
                </label>

                <textarea
                    name="options"
                    id="questionOptions"
                    rows="5"
                    placeholder="Option 1&#10;Option 2&#10;Option 3"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700 resize-y"
                >{{ old('options') }}</textarea>

                <p class="text-xs text-gray-400 mt-2">
                    Each line will be treated as a separate dropdown option.
                </p>

                @error('options')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

            </div>


            {{-- Required Toggle --}}
            <div class="bg-gray-50 border border-gray-100 rounded-xl p-5">

                <label class="flex items-center justify-between gap-4 cursor-pointer">

                    <div>
                        <h4 class="text-sm font-bold text-gray-800">
                            Required Question
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Users must answer this question before submitting.
                        </p>
                    </div>

                    <input
                        type="checkbox"
                        name="is_required"
                        value="1"
                        {{ old('is_required', true) ? 'checked' : '' }}
                        class="w-5 h-5 accent-blue-600 cursor-pointer"
                    >

                </label>

            </div>


            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row items-center gap-3 pt-5 border-t border-gray-100">

                <button
                    type="submit"
                    class="w-full sm:w-auto inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-7 py-3 rounded-xl font-semibold shadow-lg shadow-blue-200 transition"
                >

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>

                    Save Question

                </button>


                <a
                    href="{{ route('admin.assignment-questions.index') }}"
                    class="w-full sm:w-auto text-center px-7 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold transition"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>


{{-- Dynamic Options Visibility --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const typeSelect = document.getElementById('questionType');
        const optionsSection = document.getElementById('optionsSection');

        function toggleOptions() {

            if (typeSelect.value === 'choice') {
                optionsSection.classList.remove('hidden');
            } else {
                optionsSection.classList.add('hidden');
            }

        }

        typeSelect.addEventListener('change', toggleOptions);

        toggleOptions();

    });
</script>

@endsection
