
@extends('layouts.app')

@section('title', 'Careers - HAUS NUO-Pay')

@section('content')

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-blue-900 text-white">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute -top-32 -right-20 w-96 h-96 bg-blue-500 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -left-20 w-80 h-80 bg-indigo-500 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl mx-auto text-center">

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-blue-200 text-sm font-semibold mb-7">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                WE ARE HIRING
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight leading-tight mb-7">
                Build Your Future.
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-cyan-300">
                    Grow With Us.
                </span>
            </h1>

            <p class="text-base sm:text-lg lg:text-xl text-blue-100/80 leading-relaxed max-w-2xl mx-auto mb-9">
                Be part of a team that's transforming financial experiences.
                Discover exciting career opportunities and make an impact with HAUS NUO-Pay.
            </p>

            <a href="#open-positions"
               class="inline-flex items-center justify-center gap-3 px-8 py-4 rounded-xl bg-white text-blue-950 font-bold hover:bg-blue-50 hover:-translate-y-1 transition duration-300 shadow-xl">
                Explore Open Positions
                <span>→</span>
            </a>

            <p class="mt-5 text-sm text-blue-200/70">
                Explore opportunities across 21 branches
            </p>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white/5 to-transparent"></div>
</section>


<!-- STATISTICS SECTION -->
<section class="relative -mt-8 z-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">

            @php
                $stats = [
                    ['number' => '14.79 Lakh+', 'label' => 'Registered Customers', 'icon' => '👥'],
                    ['number' => '21', 'label' => 'Branches Across India', 'icon' => '🏢'],
                    ['number' => '374+', 'label' => 'Workforce', 'icon' => '🤝'],
                    ['number' => '₹0.74 Lakh Cr+', 'label' => 'Assets Under Management', 'icon' => '📈'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="bg-white rounded-2xl p-5 lg:p-7 shadow-xl shadow-slate-200/60 border border-gray-100 hover:-translate-y-1 transition duration-300">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center text-xl mb-4">
                        {{ $stat['icon'] }}
                    </div>

                    <h3 class="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ $stat['number'] }}
                    </h3>

                    <p class="text-xs sm:text-sm text-slate-500 mt-2 font-medium">
                        {{ $stat['label'] }}
                    </p>
                </div>
            @endforeach

        </div>
    </div>
</section>


<!-- WHY WORK WITH US -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-block text-blue-600 font-bold text-xs uppercase tracking-[0.2em] mb-3">
                Life at HAUS NUO-Pay
            </span>

            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">
                More Than Just a Job
            </h2>

            <p class="text-slate-500 mt-5 leading-relaxed">
                We believe great people build great companies.
                That's why we create an environment where you can thrive, grow and achieve more.
            </p>
        </div>

        @php
            $perks = [
                [
                    'icon' => '🩺',
                    'title' => 'Health & Wellness',
                    'desc' => 'Comprehensive medical insurance for you and your family.',
                    'color' => 'bg-rose-50'
                ],
                [
                    'icon' => '🕒',
                    'title' => 'Flexible Working',
                    'desc' => 'Work with flexibility and maintain a healthy work-life balance.',
                    'color' => 'bg-blue-50'
                ],
                [
                    'icon' => '🌴',
                    'title' => 'Time to Recharge',
                    'desc' => 'Generous leave policies for your personal and family moments.',
                    'color' => 'bg-emerald-50'
                ],
                [
                    'icon' => '🏆',
                    'title' => 'Rewards & Recognition',
                    'desc' => 'Get recognized and rewarded for your dedication and impact.',
                    'color' => 'bg-amber-50'
                ],
                [
                    'icon' => '📚',
                    'title' => 'Learning & Growth',
                    'desc' => 'Develop your skills with learning opportunities and mentorship.',
                    'color' => 'bg-violet-50'
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">

            @foreach($perks as $perk)
                <div class="group p-7 rounded-2xl border border-slate-100 bg-white hover:border-blue-200 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-300">

                    <div class="w-14 h-14 {{ $perk['color'] }} rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition duration-300">
                        {{ $perk['icon'] }}
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 mb-3">
                        {{ $perk['title'] }}
                    </h3>

                    <p class="text-sm text-slate-500 leading-relaxed">
                        {{ $perk['desc'] }}
                    </p>
                </div>
            @endforeach

        </div>
    </div>
</section>


<!-- OPEN POSITIONS SECTION -->
<section id="open-positions" class="py-24 bg-slate-50">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">

        <!-- SECTION HEADER -->
        <div class="text-center max-w-2xl mx-auto mb-12">

            <span class="inline-block text-blue-600 font-bold text-xs uppercase tracking-[0.2em] mb-3">
                Find Your Opportunity
            </span>

            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">
                Explore Career Opportunities
            </h2>

            <p class="text-slate-500 mt-5 leading-relaxed">
                Find the right opportunity that matches your skills, interests and career goals.
            </p>
        </div>


        <!-- FILTER CARD -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-10">

            <div class="px-6 sm:px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h3 class="text-xl font-bold text-slate-900">
                        Find Your Perfect Role
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Filter opportunities based on your preferences.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-sm text-blue-600 font-semibold">
                    <span class="text-lg">⌕</span>
                    Job Search
                </div>

            </div>

            <form method="GET" action="{{ route('careers') }}" class="p-6 sm:p-8">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <!-- DEPARTMENT -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Department
                        </label>

                        <select name="department"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl px-4 py-3.5 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            onchange="this.form.submit()">

                            <option value="">All Departments</option>

                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <!-- DESIGNATION -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Position
                        </label>

                        <select name="designation"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl px-4 py-3.5 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            onchange="this.form.submit()">

                            <option value="">All Positions</option>

                            @foreach($designations as $des)
                                <option value="{{ $des }}" {{ request('designation') == $des ? 'selected' : '' }}>
                                    {{ $des }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <!-- STATE -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            State
                        </label>

                        <select name="state"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl px-4 py-3.5 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            onchange="this.form.submit()">

                            <option value="">All States</option>

                            @foreach($states as $st)
                                <option value="{{ $st }}" {{ request('state') == $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <!-- DISTRICT -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            City / District
                        </label>

                        <select name="district"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl px-4 py-3.5 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            onchange="this.form.submit()">

                            <option value="">All Cities</option>

                            @foreach($districts as $dist)
                                <option value="{{ $dist }}" {{ request('district') == $dist ? 'selected' : '' }}>
                                    {{ $dist }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                @if(request()->anyFilled(['department', 'designation', 'state', 'district']))
                    <div class="mt-6 pt-5 border-t border-slate-100 flex justify-end">
                        <a href="{{ route('careers') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-red-500 hover:text-red-700 transition">
                            <span>✕</span>
                            Clear All Filters
                        </a>
                    </div>
                @endif

            </form>
        </div>


        <!-- JOB LIST HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

            <div>
                <h3 class="text-2xl font-extrabold text-slate-900">
                    Available Positions
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Discover your next career opportunity.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-xl text-sm font-bold w-fit">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                {{ $jobs->count() }} Open Roles
            </div>

        </div>


        <!-- JOB CARDS -->
        <div class="space-y-5">

            @forelse($jobs as $job)

                <div class="group bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-100/40 transition-all duration-300">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                        <div class="flex-1">

                            <div class="flex items-start gap-4">

                                <div class="hidden sm:flex shrink-0 w-14 h-14 rounded-2xl bg-blue-50 items-center justify-center text-2xl text-blue-600">
                                    💼
                                </div>

                                <div class="min-w-0 flex-1">

                                    <h4 class="text-xl font-bold text-slate-900 group-hover:text-blue-700 transition">
                                        {{ $job->title }}
                                    </h4>

                                    <div class="flex flex-wrap items-center gap-2 mt-3">

                                        <span class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold">
                                            {{ $job->department }}
                                        </span>

                                        <span class="inline-flex items-center px-3 py-1.5 bg-violet-50 text-violet-700 rounded-lg text-xs font-semibold">
                                            {{ $job->designation }}
                                        </span>

                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-4 text-sm text-slate-500">

                                        <span class="inline-flex items-center gap-2">
                                            <span>📍</span>
                                            {{ $job->district }}, {{ $job->state }}
                                        </span>

                                    </div>

                                    @if($job->description)
                                        <p class="text-sm text-slate-500 leading-relaxed mt-4 max-w-3xl">
                                            {{ $job->description }}
                                        </p>
                                    @endif

                                </div>

                            </div>

                        </div>


                        <!-- APPLY BUTTON -->
                        <div class="flex items-center lg:justify-end">

                            <a href="#"
                               class="inline-flex items-center justify-center gap-3 w-full lg:w-auto px-7 py-3.5 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-200 hover:-translate-y-0.5 transition duration-300">

                                Apply Now

                                <span class="text-lg">→</span>

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <!-- EMPTY STATE -->
                <div class="bg-white rounded-3xl border border-slate-200 p-10 sm:p-16 text-center">

                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">
                        🔎
                    </div>

                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mb-3">
                        No Matching Positions Found
                    </h3>

                    <p class="text-slate-500 max-w-md mx-auto mb-7">
                        We couldn't find any opportunities matching your selected filters.
                        Try changing your search criteria to explore more openings.
                    </p>

                    <a href="{{ route('careers') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition">
                        Clear Filters
                        <span>→</span>
                    </a>

                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- BOTTOM CTA -->
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-6 lg:px-8">

        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-900 px-7 py-14 sm:px-12 text-center text-white">

            <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-500/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-indigo-400/20 rounded-full blur-3xl"></div>

            <div class="relative">

                <span class="text-4xl mb-5 inline-block">🚀</span>

                <h2 class="text-3xl sm:text-4xl font-extrabold mb-5">
                    Your Next Chapter Starts Here
                </h2>

                <p class="text-blue-100/80 max-w-xl mx-auto leading-relaxed">
                    Take the next step in your professional journey.
                    Explore our open positions and become part of something meaningful.
                </p>

                <a href="#open-positions"
                   class="inline-flex items-center gap-3 mt-8 px-8 py-4 rounded-xl bg-white text-blue-950 font-bold hover:bg-blue-50 hover:-translate-y-1 transition duration-300">
                    Find Your Opportunity
                    <span>→</span>
                </a>

            </div>
        </div>

    </div>
</section>

@endsection
