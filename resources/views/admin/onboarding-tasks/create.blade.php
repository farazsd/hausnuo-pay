@extends('layouts.admin')
@section('title', 'Add Onboarding Task')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Add Onboarding Task
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Create a new employee onboarding requirement.
            </p>
        </div>

        <a href="{{ route('admin.onboarding-tasks.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-100 font-semibold shadow-sm transition">
            ← Back to Tasks
        </a>
    </div>

    {{-- Errors --}}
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

    {{-- Form Card --}}
    <div class="max-w-5xl bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-6 md:px-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white text-2xl">
                    +
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">
                        Task Information
                    </h3>
                    <p class="text-indigo-100 text-sm mt-1">
                        Enter the details of the onboarding task.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.onboarding-tasks.store') }}" method="POST" class="p-6 md:p-8 space-y-7">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Task Title <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="e.g. Upload Aadhaar Card"
                       required
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-gray-700">

                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Description
                    <span class="text-gray-400 font-normal">(Optional)</span>
                </label>

                <textarea name="description"
                          rows="4"
                          placeholder="Enter additional instructions for employees..."
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-gray-700 resize-y">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type and Order --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Task Type <span class="text-red-500">*</span>
                    </label>

                    <select name="type"
                            required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-gray-700">

                        <option value="document" {{ old('type', 'document') == 'document' ? 'selected' : '' }}>
                            Document Upload
                        </option>

                        <option value="form" {{ old('type') == 'form' ? 'selected' : '' }}>
                            Form / Text Area
                        </option>

                        <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>
                            Short Text
                        </option>

                        <option value="checkbox" {{ old('type') == 'checkbox' ? 'selected' : '' }}>
                            Checkbox Confirmation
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

                    <input type="number"
                           name="order"
                           min="0"
                           value="{{ old('order', 0) }}"
                           placeholder="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-gray-700">

                    @error('order')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Required --}}
            <div class="bg-indigo-50/60 border border-indigo-100 rounded-xl p-5">
                <label class="flex items-center justify-between gap-4 cursor-pointer">

                    <div>
                        <h4 class="text-sm font-bold text-gray-800">
                            Required Task
                        </h4>
                        <p class="text-xs text-gray-500 mt-1">
                            Employees must complete this task during onboarding.
                        </p>
                    </div>

                    <input type="checkbox"
                           name="is_required"
                           value="1"
                           {{ old('is_required', true) ? 'checked' : '' }}
                           class="w-5 h-5 accent-indigo-600 cursor-pointer">
                </label>
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-5 border-t border-gray-100">

                <button type="submit"
                        class="inline-flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-7 py-3 rounded-xl font-semibold shadow-lg shadow-indigo-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Task
                </button>

                <a href="{{ route('admin.onboarding-tasks.index') }}"
                   class="text-center px-7 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold transition">
                    Cancel
                </a>

            </div>

        </form>
    </div>
</div>

@endsection
