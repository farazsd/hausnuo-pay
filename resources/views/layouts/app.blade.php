<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HAUS NUO-Pay - Build on solid ground')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900">

    <!-- ============ NAVBAR ============ -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-600 to-brand-800 flex items-center justify-center">
                        <span class="text-white font-bold text-sm">HN</span>
                    </div>
                    <span class="font-bold text-lg tracking-tight">HAUS NUO<span class="text-brand-600">-Pay</span></span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="#" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Loans</a>
                    <a href="#" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Properties</a>
                    <a href="#" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Partners</a>
                    <a href="{{ route('careers') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Careers</a>
                    <a href="#" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Branches</a>
                    <a href="#" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Contact</a>
                </div>

                <!-- CTA -->
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600 transition">Login</a>
                    @endauth
                    <a href="#enquiry" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition shadow-sm">
                        Apply Now
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="lg:hidden p-2 text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-gray-100 bg-white px-6 py-4 space-y-3">
            <a href="#" class="block text-sm font-medium text-gray-600">Loans</a>
            <a href="#" class="block text-sm font-medium text-gray-600">Properties</a>
            <a href="#" class="block text-sm font-medium text-gray-600">Partners</a>
            <a href="{{ route('careers') }}" class="block text-sm font-medium text-gray-600">Careers</a>
            <a href="#" class="block text-sm font-medium text-gray-600">Branches</a>
            <a href="#enquiry" class="block bg-brand-600 text-white text-center font-semibold px-5 py-2.5 rounded-lg">Apply Now</a>
        </div>
    </nav>

    <!-- ============ MAIN CONTENT ============ -->
    <main>
        @yield('content')
    </main>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-600 to-brand-800 flex items-center justify-center">
                            <span class="text-white font-bold text-sm">HN</span>
                        </div>
                        <span class="font-bold text-lg text-white">HAUS NUO<span class="text-brand-400">-Pay</span></span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Housing, Finance and Growth, Made Simple. A cohesive digital ecosystem for property management, financial services, and business growth.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Loans</a></li>
                        <li><a href="#" class="hover:text-white transition">Properties</a></li>
                        <li><a href="{{ route('careers') }}" class="hover:text-white transition">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition">Branches</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>+91 9755 766 018</li>
                        <li>customercare@hausnuo.com</li>
                        <li>Mon - Sat: 10:00 AM to 07:30 PM</li>
                    </ul>
                </div>

                <!-- Address -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Head Office</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Srinivas Nagar, Kapra, Dr. AS Rao Nagar, Medchal-Malkajgiri, Secunderabad, Hyderabad – 500 062, Telangana, India
                    </p>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm text-gray-500">
                © {{ date('Y') }} Nuog Housing Payments Limited. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>