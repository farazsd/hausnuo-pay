@extends('layouts.admin')
@section('title', 'Job Applications')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Job Applications
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage and review all submitted job applications.
            </p>
        </div>

        <div class="flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-3 rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>

            <span class="font-bold text-sm">
                Total: {{ $applications->total() }} Applications
            </span>
        </div>

    </div>


    {{-- Applications Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Card Header --}}
        <div class="p-5 md:p-6 border-b border-gray-100">

            <h3 class="text-lg font-bold text-gray-800">
                All Applications
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                View applicant information and manage application status.
            </p>

        </div>


        {{-- Responsive Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">

                    <tr>
                        <th class="px-6 py-4 font-bold">Applicant</th>
                        <th class="px-6 py-4 font-bold">Contact Details</th>
                        <th class="px-6 py-4 font-bold">Job Position</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold text-center">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($applications as $app)

                        <tr class="hover:bg-blue-50/40 transition duration-200">

                            {{-- Applicant --}}
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg uppercase flex-shrink-0">
                                        {{ substr($app->name, 0, 1) }}
                                    </div>

                                    <div>
                                        <p class="font-bold text-gray-800">
                                            {{ $app->name }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            Applicant
                                        </p>
                                    </div>

                                </div>

                            </td>


                            {{-- Contact --}}
                            <td class="px-6 py-5">

                                <div class="space-y-2">

                                    <div class="flex items-center gap-2 text-gray-700">

                                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>

                                        <span class="truncate max-w-[180px]">
                                            {{ $app->email }}
                                        </span>

                                    </div>

                                    <div class="flex items-center gap-2 text-gray-500">

                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.163 21 3 14.837 3 7V5z"/>
                                        </svg>

                                        {{ $app->phone }}

                                    </div>

                                </div>

                            </td>


                            {{-- Job --}}
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-2">

                                    <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">

                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M3 6h18v14H3z"/>
                                        </svg>

                                    </div>

                                    <span class="font-semibold text-gray-700">
                                        {{ $app->jobOpening->title ?? 'N/A' }}
                                    </span>

                                </div>

                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-5">

                                @php
                                    $status = strtolower($app->status ?? 'pending');

                                    $statusStyles = [
                                        'pending' => 'bg-yellow-50 text-yellow-700',
                                        'approved' => 'bg-green-50 text-green-700',
                                        'accepted' => 'bg-green-50 text-green-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                        'shortlisted' => 'bg-blue-50 text-blue-700',
                                        'reviewed' => 'bg-purple-50 text-purple-700',
                                        'interview' => 'bg-indigo-50 text-indigo-700',
                                    ];

                                    $statusClass = $statusStyles[$status] ?? 'bg-gray-100 text-gray-700';
                                @endphp

                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold {{ $statusClass }}">

                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>

                                    {{ ucfirst($app->status ?? 'Pending') }}

                                </span>

                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-5">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- View --}}
                                    <a href="{{ route('admin.applications.show', $app) }}"
                                       title="View Application"
                                       class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">

                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>

                                    </a>


                                    {{-- Delete --}}
                                    <form action="{{ route('admin.applications.destroy', $app) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this application?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Delete Application"
                                                class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                            </svg>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- Empty State --}}
                        <tr>

                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">

                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>

                                    </div>

                                    <h3 class="text-lg font-bold text-gray-700">
                                        No Applications Found
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Job applications will appear here when candidates apply.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if($applications->hasPages())

            <div class="px-5 py-5 border-t border-gray-100 bg-gray-50">

                {{ $applications->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
