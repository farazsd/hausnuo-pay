@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h2 class="text-2xl font-bold mb-6">Dashboard</h2>

<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Job Openings</p>
        <p class="text-2xl font-bold">{{ $counts['jobs'] }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Job Applications</p>
        <p class="text-2xl font-bold">{{ $counts['applications'] }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Enquiries</p>
        <p class="text-2xl font-bold">{{ $counts['enquiries'] }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Loan Applications</p>
        <p class="text-2xl font-bold">{{ $counts['loanApplications'] }}</p>
    </div>
</div>

<div class="grid grid-cols-2 gap-6">
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-bold mb-3">Recent Job Applications</h3>
        @forelse($jobApplications as $app)
            <p class="border-b py-2">{{ $app->name }} - {{ $app->email }}</p>
        @empty
            <p class="text-gray-500">No applications yet.</p>
        @endforelse
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-bold mb-3">Recent Loan Applications</h3>
        @forelse($loanApplications as $app)
            <p class="border-b py-2">{{ $app->name }} - {{ $app->loan_type }}</p>
        @empty
            <p class="text-gray-500">No loan applications yet.</p>
        @endforelse
    </div>
</div>
@endsection