@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-16 bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight" style="color: #0f172a;">
                        Seamless payments for modern business
                    </h1>
                    <p class="text-lg mb-8 leading-relaxed" style="color: #64748b;">
                        Simplify your transactions with our secure payment gateway. Accept payments globally with ease.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors text-center">
                            Get Started
                        </a>
                        <a href="{{ route('pricing') }}" class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-gray-400 transition-colors text-center">
                            View Pricing
                        </a>
                    </div>
                </div>
                <div data-aos="fade-left" class="relative">
                    <img src="{{ asset('img.png') }}" alt="ProPay Dashboard" class="w-full h-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: #0f172a;">Powerful features for your business</h2>
                <p class="text-lg" style="color: #64748b;">Everything you need to accept payments and grow your business</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Multiple Payment Methods</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Accept payments via Cards, Bank transfers, and Mobile Wallets. Support all major payment methods.
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Analytics Dashboard</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Track and manage your payments with real-time insights and comprehensive analytics.
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Easy API Integration</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Integrate ProPay instantly with our clean API. Get started in minutes with comprehensive documentation.
                    </p>
                </div>
                
                <!-- Feature 4 -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Reporting & Analytics</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Get detailed reports and analytics on your payment transactions. Make data-driven decisions.
                    </p>
                </div>
                
                <!-- Feature 5 -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Instant Verification</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Verify your account instantly and start accepting payments right away. No lengthy approval processes.
                    </p>
                </div>
                
                <!-- Feature 6 -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Bank-Level Security</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Your transactions are protected with 256-bit SSL encryption and PCI DSS compliant infrastructure.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: #0f172a;">How it works</h2>
                <p class="text-lg" style="color: #64748b;">Get started in three simple steps</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-lg mr-4">1</div>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-3" style="color: #0f172a;">Sign Up</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Create your account in less than 2 minutes. Complete verification to unlock all features.
                    </p>
                </div>
                
                <!-- Step 2 -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-lg mr-4">2</div>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-3" style="color: #0f172a;">Integrate</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Integrate our API into your platform. We provide comprehensive documentation and support.
                    </p>
                </div>
                
                <!-- Step 3 -->
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-lg mr-4">3</div>
                    </div>
                    <h3 class="text-xl font-semibold mb-3" style="color: #0f172a;">Start Accepting Payments</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Start accepting payments from customers worldwide. Track everything in your dashboard.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-indigo-600">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl font-bold text-white mb-2">10,000+</div>
                    <div class="text-indigo-100">Active Merchants</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl font-bold text-white mb-2">50+</div>
                    <div class="text-indigo-100">Countries Supported</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl font-bold text-white mb-2">99.9%</div>
                    <div class="text-indigo-100">Uptime Guarantee</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="400">
                    <div class="text-4xl font-bold text-white mb-2">24/7</div>
                    <div class="text-indigo-100">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-white">
        <div class="container-custom text-center">
            <div data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: #0f172a;">Ready to get started?</h2>
                <p class="text-lg mb-8 max-w-2xl mx-auto" style="color: #64748b;">Join thousands of businesses already using ProPay to process payments seamlessly.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                        Start Free Trial
                    </a>
                    <a href="{{ route('contact') }}" class="px-8 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-gray-400 transition-colors">
                        Contact Sales
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
