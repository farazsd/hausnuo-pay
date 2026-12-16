<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-4">
            <h1 class="text-xl font-bold mb-6">HAUS NUO Admin</h1>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Dashboard</a>
                <a href="{{ route('admin.loans.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Loans</a>
                <a href="{{ route('admin.properties.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Properties</a>
                <a href="{{ route('admin.partners.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Lending Partners</a>
                <a href="{{ route('admin.jobs.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Job Openings</a>
                <a href="{{ route('admin.applications.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Job Applications</a>
                <a href="{{ route('admin.assignment-questions.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Assignment Questions</a>
                <a href="{{ route('admin.onboarding-tasks.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Onboarding Tasks</a>
                <a href="{{ route('admin.branches.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Branches</a>
                <a href="{{ route('admin.faqs.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">FAQs</a>
                <a href="{{ route('admin.enquiries.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Enquiries</a>
                <a href="{{ route('admin.loan-applications.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Loan Applications</a>
                <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Site Settings</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>