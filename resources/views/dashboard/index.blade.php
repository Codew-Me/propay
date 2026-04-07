@extends('layouts.app')

@section('content')
    <section class="pt-24 pb-16 min-h-screen bg-gray-50">
        <div class="container-custom">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold mb-2" style="color: #0f172a;">
                            Welcome, {{ Auth::user()->business_name ?? Auth::user()->name }}
                        </h1>
                        <p class="text-sm" style="color: #64748b;">
                            Manage your payments and transactions
                        </p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="mt-4 md:mt-0">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2 text-sm font-medium border border-gray-300 rounded hover:bg-gray-50 transition-colors"
                                style="color: #475569;">
                            Logout
                        </button>
                    </form>
                </div>

                <!-- Dashboard Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Account Info Card -->
                    <div class="bg-white border border-gray-200 p-6 rounded">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 rounded flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold ml-4" style="color: #0f172a;">Account Information</h3>
                        </div>
                        <div class="space-y-4">
                            <div class="pb-4 border-b border-gray-200">
                                <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Email Address</p>
                                <p class="text-sm font-medium" style="color: #0f172a;">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="pb-4 border-b border-gray-200">
                                <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Phone Number</p>
                                <p class="text-sm font-medium" style="color: #0f172a;">{{ Auth::user()->phone ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Business Type</p>
                                <p class="text-sm font-medium" style="color: #0f172a;">{{ Auth::user()->business_type ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Card -->
                    <div class="bg-white border border-gray-200 p-6 rounded">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 rounded flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold ml-4" style="color: #0f172a;">Quick Actions</h3>
                        </div>
                        <div class="space-y-3">
                            <a href="{{ route('features') }}" 
                               class="flex items-center justify-between w-full px-4 py-3 border border-gray-200 rounded hover:border-gray-300 transition-colors">
                                <span class="text-sm font-medium" style="color: #0f172a;">View Features</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="{{ route('pricing') }}" 
                               class="flex items-center justify-between w-full px-4 py-3 border border-gray-200 rounded hover:border-gray-300 transition-colors">
                                <span class="text-sm font-medium" style="color: #0f172a;">View Pricing</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="{{ route('contact') }}" 
                               class="flex items-center justify-between w-full px-4 py-3 border border-gray-200 rounded hover:border-gray-300 transition-colors">
                                <span class="text-sm font-medium" style="color: #0f172a;">Get Support</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Transaction Analytics Section -->
                <div class="bg-white border border-gray-200 p-6 rounded mb-6">
                    <h2 class="text-lg font-semibold mb-4" style="color: #0f172a;">Transaction Analytics</h2>
                    <div class="bg-gray-50 border border-gray-200 rounded p-8 text-center">
                        <p class="text-sm mb-2" style="color: #64748b;">No transaction data available yet</p>
                        <p class="text-xs" style="color: #94a3b8;">Once you start processing payments, analytics will appear here</p>
                    </div>
                </div>

                <!-- Recent Transactions Section -->
                <div class="bg-white border border-gray-200 p-6 rounded mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold" style="color: #0f172a;">Recent Transactions</h2>
                        <a href="{{ route('merchant.reports') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">View All</a>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded p-8 text-center">
                        <p class="text-sm" style="color: #64748b;">No transactions yet</p>
                        <p class="text-xs mt-2" style="color: #94a3b8;">Transactions will appear here once customers make payments through your payment gateway</p>
                    </div>
                </div>

                <!-- Getting Started -->
                <div class="bg-white border border-gray-200 p-6 rounded">
                    <h2 class="text-lg font-semibold mb-4" style="color: #0f172a;">Getting Started</h2>
                    <p class="mb-4 text-sm" style="color: #64748b;">
                        Welcome to ProPay! Your account has been created successfully. Here's what you can do next:
                    </p>
                    <ul class="list-disc list-inside space-y-2 text-sm" style="color: #64748b;">
                        <li><strong>What are Transactions?</strong> Transactions are payment records - each time a customer pays you through ProPay, it creates a transaction with details like amount, payment method, and status.</li>
                        <li>Explore our features and pricing plans</li>
                        <li>Integrate ProPay API into your application</li>
                        <li>Start accepting payments from your customers</li>
                        <li>View analytics and manage transactions from your dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
