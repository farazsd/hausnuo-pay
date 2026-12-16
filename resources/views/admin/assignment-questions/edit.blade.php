@extends('layouts.admin')
@section('title', 'Edit Question')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Edit Assignment Question
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Update your assignment question and its settings.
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

            <h4 class="font-bold text-red-700 mb-2">
                Please fix the following errors:
            </h4>

            <ul class="list-disc pl-8 text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- Main Card --}}
    <div class="max-w-5xl bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">


        {{-- Card Header --}}
        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-6 md:px-8">

            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">

                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>

                </div>

                <div>
                    <h3 class="text-xl font-bold text-white">
                        Update Question Information
                    </h3>

                    <p class="text-blue-100 text-sm mt-1">
                        Modify the details and save your changes.
                    </p>
                </div>

            </div>

        </div>


        {{-- Form --}}
        <form
            action="{{ route('admin.assignment-questions.update', $assignmentQuestion) }}"
            method="POST"
            class="p-6 md:p-8 space-y-7"
        >

            @csrf
            @method('PUT')


            {{-- Question --}}
            <div>

                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Question <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="question"
                    value="{{ old('question', $assignmentQuestion->question) }}"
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
                    placeholder="Provide additional information..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700 resize-y"
                >{{ old('description', $assignmentQuestion->description) }}</textarea>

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

                        @foreach([
                            'text' => 'Short Text',
                            'textarea' => 'Long Text',
                            'file' => 'File Upload',
                            'choice' => 'Dropdown Choice'
                        ] as $value => $label)

                            <option
                                value="{{ $value }}"
                                {{ old('type', $assignmentQuestion->type) == $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>

                        @endforeach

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
                        value="{{ old('order', $assignmentQuestion->order) }}"
                        min="0"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700"
                    >

                    @error('order')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>

            </div>


            {{-- Choice Options --}}
            <div id="optionsSection" class="{{ old('type', $assignmentQuestion->type) == 'choice' ? '' : 'hidden' }}">

                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Dropdown Options
                    <span class="text-gray-400 font-normal">(One option per line)</span>
                </label>

                <textarea
                    name="options"
                    rows="5"
                    placeholder="Option 1&#10;Option 2&#10;Option 3"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-gray-700 resize-y"
                >{{ old('options', $assignmentQuestion->options ? implode("\n", $assignmentQuestion->options) : '') }}</textarea>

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
                        {{ old('is_required', $assignmentQuestion->is_required) ? 'checked' : '' }}
                        class="w-5 h-5 accent-blue-600 cursor-pointer"
                    >

                </label>

            </div>


            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center gap-3 pt-5 border-t border-gray-100">

                <button
                    type="submit"
                    class="w-full sm:w-auto inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-7 py-3 rounded-xl font-semibold shadow-lg shadow-blue-200 transition"
                >

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>

                    Update Question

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
