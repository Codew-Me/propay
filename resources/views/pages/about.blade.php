@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="container-custom text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4" style="color: #0f172a;">
                About ProPay
            </h1>
            <p class="text-lg max-w-2xl mx-auto" style="color: #64748b;">
                We're on a mission to revolutionize payment processing with cutting-edge technology and exceptional security.
            </p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold mb-6" style="color: #0f172a;">Our Mission</h2>
                    <p class="text-base mb-4 leading-relaxed" style="color: #475569;">
                        At ProPay, we believe that every business, regardless of size, deserves access to world-class payment processing solutions. Our mission is to democratize financial technology by providing secure, affordable, and easy-to-use payment infrastructure.
                    </p>
                    <p class="text-base leading-relaxed" style="color: #475569;">
                        We're committed to empowering businesses to grow by removing barriers to payment acceptance and providing the tools they need to succeed in today's digital economy.
                    </p>
                </div>
                <div class="bg-gray-50 border border-gray-200 p-8">
                    <div class="space-y-6">
                        <div class="border-b border-gray-200 pb-4">
                            <div class="text-3xl font-bold mb-1" style="color: #0f172a;">10,000+</div>
                            <div class="text-sm" style="color: #64748b;">Active Merchants</div>
                        </div>
                        <div class="border-b border-gray-200 pb-4">
                            <div class="text-3xl font-bold mb-1" style="color: #0f172a;">$2B+</div>
                            <div class="text-sm" style="color: #64748b;">Processed Annually</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold mb-1" style="color: #0f172a;">99.9%</div>
                            <div class="text-sm" style="color: #64748b;">Uptime Guarantee</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision Section -->
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <div class="bg-white border border-gray-200 p-8">
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold mb-1" style="color: #0f172a;">Security First</h3>
                                    <p class="text-sm" style="color: #64748b;">Bank-level encryption and PCI DSS compliance</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold mb-1" style="color: #0f172a;">Lightning Fast</h3>
                                    <p class="text-sm" style="color: #64748b;">Process payments in milliseconds</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold mb-1" style="color: #0f172a;">Global Reach</h3>
                                    <p class="text-sm" style="color: #64748b;">Accept payments from 50+ countries</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-3xl font-bold mb-6" style="color: #0f172a;">Our Vision</h2>
                    <p class="text-base mb-4 leading-relaxed" style="color: #475569;">
                        We envision a world where payment processing is seamless, secure, and accessible to everyone. Our vision extends beyond just processing transactions – we're building the infrastructure that powers the future of commerce.
                    </p>
                    <p class="text-base mb-6 leading-relaxed" style="color: #475569;">
                        By combining innovative technology with exceptional customer service, we're creating a payment platform that adapts to your business needs and scales with your growth.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-indigo-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm" style="color: #64748b;">Innovation-driven development</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-indigo-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm" style="color: #64748b;">Customer-centric approach</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-indigo-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm" style="color: #64748b;">Continuous improvement</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-indigo-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm" style="color: #64748b;">Global accessibility</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Security & Reliability Section -->
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4" style="color: #0f172a;">Security & Reliability</h2>
                <p class="text-lg" style="color: #64748b;">Your data security is our top priority</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">PCI DSS Compliant</h3>
                    <p class="text-sm" style="color: #64748b;">Level 1 PCI DSS certified, the highest level of security certification</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">256-bit SSL Encryption</h3>
                    <p class="text-sm" style="color: #64748b;">Bank-level encryption ensures your data is always protected</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" style="color: #0f172a;">99.9% Uptime</h3>
                    <p class="text-sm" style="color: #64748b;">Guaranteed reliability with redundant infrastructure</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-indigo-600">
        <div class="container-custom text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Join Us on Our Journey</h2>
            <p class="text-lg text-indigo-100 mb-8 max-w-2xl mx-auto">Be part of the future of payments. Get started with ProPay today.</p>
            <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                Get Started
            </a>
        </div>
    </section>
@endsection
