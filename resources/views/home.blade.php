@extends('layouts.app')

@section('title', 'HAUS NUO-Pay - Build on solid ground')

@section('content')

<!-- ============ HERO SECTION ============ -->
<section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-4xl mx-auto text-center animate-fade-in">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur px-4 py-1.5 rounded-full text-sm font-medium mb-8 border border-white/20">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                Digital Partner Platform · HAUS NUO-Pay
            </div>
            <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight mb-6 leading-tight">
                Build on <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-300 to-white">solid ground.</span>
            </h1>
            <p class="text-lg lg:text-xl text-brand-100 max-w-2xl mx-auto mb-10 leading-relaxed">
                Nuog Housing Payments brings property management, financial services, business growth and careers together in one place. Pick where you want to start.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">
                <a href="#loans" class="bg-white text-brand-900 font-semibold px-8 py-3.5 rounded-xl hover:bg-brand-50 transition shadow-lg">
                    Explore Loans
                </a>
                <a href="#enquiry" class="bg-brand-600 hover:bg-brand-500 text-white font-semibold px-8 py-3.5 rounded-xl transition border border-white/20">
                    Apply Now
                </a>
            </div>
            <div class="flex flex-wrap justify-center gap-6 text-sm text-brand-200">
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> 100% digital</span>
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> Paperless e-KYC</span>
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> No branch visits</span>
            </div>
        </div>
    </div>
</section>

<!-- ============ FEATURES SECTION ============ -->
<section class="py-20 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $features = [
                    ['icon' => '💰', 'title' => 'Loans that move at your speed', 'desc' => 'Instant, Personal and Doctor Loans. Apply online in minutes.'],
                    ['icon' => '🏢', 'title' => 'Your property, looked after', 'desc' => 'Rent collection, tenant care and maintenance from one team.'],
                    ['icon' => '🚀', 'title' => 'Ready to start your growth?', 'desc' => 'Funding guidance and partners to launch or scale your business.'],
                    ['icon' => '💼', 'title' => 'We are hiring', 'desc' => 'Join a passionate team and build a modern financial experience.'],
                ];
            @endphp
            @foreach($features as $feature)
            <div class="group bg-white p-7 rounded-2xl shadow-soft hover:shadow-card-hover transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                <div class="w-14 h-14 rounded-xl bg-brand-50 flex items-center justify-center text-2xl mb-5 group-hover:bg-brand-100 transition">
                    {{ $feature['icon'] }}
                </div>
                <h3 class="font-bold text-lg mb-2 text-gray-900">{{ $feature['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============ LOANS SECTION ============ -->
<section id="loans" class="py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="max-w-2xl mb-14">
            <p class="text-brand-600 font-semibold text-sm uppercase tracking-wider mb-2">Lending Solutions</p>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Fund Your Next Move with a Smarter Loan</h2>
            <p class="text-gray-500">We partner with private banks and NBFCs, including our subsidiary Aadi Fincash, to give you the most competitive rates.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($loans as $loan)
            <div class="group bg-white border border-gray-100 rounded-2xl p-7 shadow-soft hover:shadow-card-hover transition-all duration-300 hover:-translate-y-1 flex flex-col">
                <span class="inline-flex self-start text-xs font-bold text-brand-700 bg-brand-50 px-3 py-1 rounded-full uppercase tracking-wide">{{ $loan->tag }}</span>
                <h3 class="text-xl font-bold mt-4 mb-3 text-gray-900">{{ $loan->name }}</h3>
                <p class="text-gray-500 text-sm mb-5 leading-relaxed flex-grow">{{ $loan->description }}</p>
                <div class="border-t border-gray-100 pt-4 mb-5 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Max Limit</span>
                        <span class="font-semibold text-gray-900">{{ $loan->max_limit }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Starting APR</span>
                        <span class="font-semibold text-gray-900">{{ $loan->starting_apr }}</span>
                    </div>
                </div>
                <ul class="text-sm text-gray-600 space-y-2 mb-6">
                    @foreach($loan->features ?? [] as $feature)
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>
                <a href="#enquiry" class="bg-brand-600 hover:bg-brand-700 text-white text-center font-semibold py-3 rounded-xl transition">
                    Apply for {{ $loan->name }}
                </a>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 bg-gray-50 rounded-2xl">
                <p class="text-gray-400">No loans available yet. Admin panel se add karein.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ EMI CALCULATOR SECTION ============ -->
<section class="py-20 lg:py-24 bg-gray-50">
    <div class="max-w-5xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-brand-600 font-semibold text-sm uppercase tracking-wider mb-2">Interactive Loan Planner</p>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Plan Your Repayment with EMI Calculator</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Calculate your monthly installment, interest cost and repayment schedule instantly before applying.</p>
        </div>

        <div class="bg-white p-8 lg:p-10 rounded-2xl shadow-card border border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <div>
                    <label class="block font-semibold text-gray-900 mb-3">Loan Amount (₹)</label>
                    <input type="range" id="loanAmount" min="10000" max="5000000" value="300000" step="10000" class="w-full accent-brand-600" oninput="calculateEMI()">
                    <p class="text-sm mt-2 font-semibold text-brand-700">₹<span id="loanAmountValue">3,00,000</span></p>
                </div>
                <div>
                    <label class="block font-semibold text-gray-900 mb-3">Interest Rate (% p.a.)</label>
                    <input type="range" id="interestRate" min="8" max="28" value="12" step="0.5" class="w-full accent-brand-600" oninput="calculateEMI()">
                    <p class="text-sm mt-2 font-semibold text-brand-700"><span id="interestRateValue">12</span>% p.a.</p>
                </div>
                <div>
                    <label class="block font-semibold text-gray-900 mb-3">Tenure (Months)</label>
                    <input type="range" id="tenure" min="3" max="60" value="24" step="1" class="w-full accent-brand-600" oninput="calculateEMI()">
                    <p class="text-sm mt-2 font-semibold text-brand-700"><span id="tenureValue">24</span> months</p>
                </div>
            </div>

            <div class="bg-gradient-to-br from-brand-600 to-brand-800 p-8 rounded-2xl text-center text-white mb-8">
                <p class="text-sm text-brand-100 mb-2">Your Monthly EMI</p>
                <p class="text-5xl font-extrabold">₹<span id="emiResult">14,122</span></p>
                <p class="text-sm text-brand-100 mt-2">Per month for <span id="tenureResult">24</span> months</p>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="bg-gray-50 p-4 rounded-xl text-center">
                    <p class="text-xs text-gray-500 mb-1">Principal Amount</p>
                    <p class="font-bold text-gray-900">₹<span id="principalResult">3,00,000</span></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl text-center">
                    <p class="text-xs text-gray-500 mb-1">Total Interest</p>
                    <p class="font-bold text-gray-900">₹<span id="interestResult">38,928</span></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl text-center">
                    <p class="text-xs text-gray-500 mb-1">Total Amount</p>
                    <p class="font-bold text-gray-900">₹<span id="totalResult">3,38,928</span></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ PROPERTIES SECTION ============ -->
<section class="py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="max-w-2xl mb-14">
            <p class="text-brand-600 font-semibold text-sm uppercase tracking-wider mb-2">Property Management</p>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Residential, Commercial & Retail Spaces Under One Roof</h2>
            <p class="text-gray-500">Browse our properties across Hyderabad, Bengaluru and Lucknow. We handle end-to-end leasing, rent collection, tenant care, and facility maintenance.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($properties as $property)
            <div class="group bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-soft hover:shadow-card-hover transition-all duration-300 hover:-translate-y-1">
                <div class="bg-gradient-to-br from-brand-100 to-brand-50 h-44 flex items-center justify-center">
                    <span class="text-brand-700 font-bold text-lg">{{ $property->category }}</span>
                </div>
                <div class="p-7">
                    <span class="text-xs font-bold text-green-700 bg-green-50 px-3 py-1 rounded-full uppercase">{{ $property->status }}</span>
                    <h3 class="text-xl font-bold mt-3 mb-1 text-gray-900">{{ $property->name }}</h3>
                    <p class="text-sm text-gray-500 mb-3">{{ $property->city }} · {{ $property->location }}</p>
                    <p class="text-sm font-semibold text-gray-700 mb-4">{{ $property->highlight }}</p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        @foreach($property->features ?? [] as $feature)
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-brand-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 bg-gray-50 rounded-2xl">
                <p class="text-gray-400">No properties available yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ PARTNERS SECTION ============ -->
<section class="py-20 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="max-w-2xl mb-14">
            <p class="text-brand-600 font-semibold text-sm uppercase tracking-wider mb-2">Lending Network</p>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Banks & NBFCs That Back Your Loan</h2>
            <p class="text-gray-500">We partner with multiple private banks and regulated NBFCs, including our subsidiary Aadi Fincash Private Limited.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($partners as $partner)
            <div class="bg-white p-7 rounded-2xl shadow-soft hover:shadow-card-hover transition-all duration-300 border border-gray-100">
                <span class="text-xs font-bold text-accent-600 bg-amber-50 px-3 py-1 rounded-full uppercase">{{ $partner->badge }}</span>
                <h3 class="text-lg font-bold mt-3 mb-3 text-gray-900">{{ $partner->name }}</h3>
                <p class="text-sm text-gray-500 mb-5 leading-relaxed">{{ $partner->description }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Supported Products</p>
                <ul class="text-sm text-gray-600 space-y-1.5">
                    @foreach($partner->supported_products ?? [] as $product)
                        <li class="flex items-start gap-2">
                            <span class="text-brand-500">•</span> {{ $product }}
                        </li>
                    @endforeach
                </ul>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 bg-gray-50 rounded-2xl">
                <p class="text-gray-400">No partners available yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ STATS SECTION ============ -->
<section class="py-20 lg:py-24 bg-gradient-to-br from-brand-900 to-brand-950 text-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-4xl lg:text-5xl font-extrabold mb-2">14.79 Lakh+</p>
                <p class="text-sm text-brand-200">registered customers</p>
            </div>
            <div>
                <p class="text-4xl lg:text-5xl font-extrabold mb-2">21</p>
                <p class="text-sm text-brand-200">branches across India</p>
            </div>
            <div>
                <p class="text-4xl lg:text-5xl font-extrabold mb-2">374+</p>
                <p class="text-sm text-brand-200">workforce, and many more to join</p>
            </div>
            <div>
                <p class="text-4xl lg:text-5xl font-extrabold mb-2">₹0.74 Lakh Cr+</p>
                <p class="text-sm text-brand-200">Assets Under Management</p>
            </div>
        </div>
    </div>
</section>

<!-- ============ FAQ SECTION ============ -->
<section class="py-20 lg:py-24">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-brand-600 font-semibold text-sm uppercase tracking-wider mb-2">Got Questions?</p>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">Frequently Asked Questions</h2>
        </div>

        <div class="space-y-4">
            @forelse($faqs as $faq)
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-soft hover:shadow-card transition">
                <h3 class="font-semibold text-gray-900 mb-2">{{ $faq->question }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $faq->answer }}</p>
            </div>
            @empty
            <div class="text-center py-12 bg-gray-50 rounded-2xl">
                <p class="text-gray-400">No FAQs available yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ ENQUIRY SECTION ============ -->
<section id="enquiry" class="py-20 lg:py-24 bg-gray-50">
    <div class="max-w-2xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10">
            <p class="text-brand-600 font-semibold text-sm uppercase tracking-wider mb-2">Send an Enquiry</p>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">How can we help you?</h2>
            <p class="text-gray-500">Fill out the form below and our team will get back to you shortly with the best financial solutions tailored for you.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl mb-6 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('enquiry.store') }}" method="POST" class="bg-white p-8 lg:p-10 rounded-2xl shadow-card border border-gray-100 space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block font-semibold text-gray-900 text-sm mb-2">Name</label>
                    <input type="text" name="name" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition" required>
                </div>
                <div>
                    <label class="block font-semibold text-gray-900 text-sm mb-2">Phone</label>
                    <input type="text" name="phone" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition" required>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-gray-900 text-sm mb-2">Email</label>
                <input type="email" name="email" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
            </div>
            <div>
                <label class="block font-semibold text-gray-900 text-sm mb-2">Subject</label>
                <input type="text" name="subject" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
            </div>
            <div>
                <label class="block font-semibold text-gray-900 text-sm mb-2">Message</label>
                <textarea name="message" rows="4" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition" required></textarea>
            </div>
            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold py-3.5 rounded-xl transition shadow-sm">
                Submit Enquiry
            </button>
        </form>
    </div>
</section>

<!-- EMI Calculator Script -->
<script>
function formatIndianNumber(num) {
    return num.toLocaleString('en-IN');
}
function calculateEMI() {
    const P = parseFloat(document.getElementById('loanAmount').value);
    const R = parseFloat(document.getElementById('interestRate').value) / 12 / 100;
    const N = parseInt(document.getElementById('tenure').value);
    document.getElementById('loanAmountValue').textContent = formatIndianNumber(P);
    document.getElementById('interestRateValue').textContent = document.getElementById('interestRate').value;
    document.getElementById('tenureValue').textContent = N;
    document.getElementById('tenureResult').textContent = N;
    const emi = (P * R * Math.pow(1 + R, N)) / (Math.pow(1 + R, N) - 1);
    const totalAmount = emi * N;
    const totalInterest = totalAmount - P;
    document.getElementById('emiResult').textContent = formatIndianNumber(Math.round(emi));
    document.getElementById('principalResult').textContent = formatIndianNumber(P);
    document.getElementById('interestResult').textContent = formatIndianNumber(Math.round(totalInterest));
    document.getElementById('totalResult').textContent = formatIndianNumber(Math.round(totalAmount));
}
calculateEMI();
</script>

@endsection