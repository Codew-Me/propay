@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="container-custom text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4" style="color: #0f172a;">
                Powerful Features
            </h1>
            <p class="text-lg max-w-2xl mx-auto" style="color: #64748b;">
                Everything you need to accept payments, manage transactions, and grow your business
            </p>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4" style="color: #0f172a;">Smart payments. You're in control.</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white p-6 border border-gray-200 hover:shadow-sm transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Multiple Payment Methods</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Accept payments via Cards, Bank transfers, and Mobile Wallets. Support all major payment methods your customers prefer.
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white p-6 border border-gray-200 hover:shadow-sm transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Analytics Dashboard</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Track & manage your payments, transactions, and spending. All in one place with real-time insights and comprehensive analytics.
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white p-6 border border-gray-200 hover:shadow-sm transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Easy API Integration</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Integrate ProPay instantly with our clean API. Get started in minutes with comprehensive documentation and developer support.
                    </p>
                </div>
                
                <!-- Feature 4 -->
                <div class="bg-white p-6 border border-gray-200 hover:shadow-sm transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Reporting & Analytics</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Get detailed reports and analytics on your payment transactions. Make data-driven decisions with comprehensive insights.
                    </p>
                </div>
                
                <!-- Feature 5 -->
                <div class="bg-white p-6 border border-gray-200 hover:shadow-sm transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">Instant Verification</h3>
                    <p class="text-sm leading-relaxed" style="color: #64748b;">
                        Verify your account instantly and start accepting payments right away. No lengthy approval processes.
                    </p>
                </div>
                
                <!-- Feature 6 -->
                <div class="bg-white p-6 border border-gray-200 hover:shadow-sm transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    <!-- CTA Section -->
    <section class="py-16 bg-indigo-600">
        <div class="container-custom text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Get Started?</h2>
            <p class="text-lg text-indigo-100 mb-8 max-w-2xl mx-auto">Start using ProPay today and experience the difference.</p>
            <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                Get Started
            </a>
        </div>
    </section>
@endsection
