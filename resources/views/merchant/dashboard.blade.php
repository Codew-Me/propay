@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold mb-1" style="color: #0f172a;">Merchant Dashboard</h1>
            <p class="text-sm" style="color: #64748b;">Welcome back, {{ auth()->user()->business_name }}</p>
        </div>

        <!-- Package Info -->
        @if($package)
            <div class="bg-indigo-50 border border-indigo-200 p-4 rounded mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Active Package</p>
                        <p class="text-sm font-semibold" style="color: #0f172a;">{{ $package->name }} Plan - {{ number_format($package->transaction_fee_percentage, 2) }}% + ${{ number_format($package->transaction_fee_fixed, 2) }} per transaction</p>
                    </div>
                    <a href="{{ route('profile') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">View Details</a>
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded mb-6">
                <p class="text-sm" style="color: #92400e;">⚠️ No active package. <a href="{{ route('pricing') }}" class="font-medium underline">Purchase a package</a> to start accepting payments.</p>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium mb-1" style="color: #64748b;">Total Transactions</p>
                        <p class="text-2xl font-bold" style="color: #0f172a;">{{ number_format($totalTransactions) }}</p>
                    </div>
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium mb-1" style="color: #64748b;">Total Revenue (Gross)</p>
                        <p class="text-2xl font-bold" style="color: #0f172a;">{{ number_format($totalRevenue, 2) }} {{ $recentTransactions->first()->currency ?? 'LKR' }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-50 border border-green-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium mb-1" style="color: #64748b;">Total Fees Charged</p>
                        <p class="text-2xl font-bold" style="color: #0f172a;">{{ number_format($totalFees, 2) }} {{ $recentTransactions->first()->currency ?? 'LKR' }}</p>
                        <p class="text-xs mt-1" style="color: #64748b;">ProPay platform fees</p>
                    </div>
                    <div class="w-10 h-10 bg-red-50 border border-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium mb-1" style="color: #64748b;">Available Balance</p>
                        <p class="text-2xl font-bold" style="color: #0f172a;">{{ number_format($availableBalance, 2) }} {{ $recentTransactions->first()->currency ?? 'LKR' }}</p>
                        <p class="text-xs mt-1" style="color: #64748b;">Ready for settlement</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-50 border border-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart and Recent Transactions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Analytics Chart -->
            <div class="bg-white border border-gray-200 p-6">
                <h3 class="text-lg font-semibold mb-4" style="color: #0f172a;">Transaction Analytics</h3>
                <canvas id="analyticsChart" height="200"></canvas>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold" style="color: #0f172a;">Recent Transactions</h3>
                    <a href="{{ route('merchant.reports') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">View All</a>
                </div>
                <div class="space-y-2">
                    @forelse($recentTransactions as $transaction)
                        <div class="flex items-center justify-between p-3 border border-gray-200">
                            <div class="flex-1">
                                <p class="text-sm font-medium" style="color: #0f172a;">{{ $transaction->order_id }}</p>
                                <p class="text-xs" style="color: #64748b;">{{ $transaction->created_at->diffForHumans() }}</p>
                                @if($transaction->status === 'completed' && $transaction->fee_amount > 0)
                                    <p class="text-xs mt-1" style="color: #64748b;">
                                        Fee: {{ number_format($transaction->fee_amount, 2) }} | Net: {{ number_format($transaction->net_amount, 2) }}
                                    </p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold" style="color: #0f172a;">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</p>
                                <span class="text-xs px-2 py-0.5 {{ $transaction->status === 'completed' ? 'bg-green-50 text-green-700' : ($transaction->status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700') }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm py-8" style="color: #64748b;">No transactions yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Settlement Request -->
        @if($availableBalance > 0)
            <div class="bg-white border border-gray-200 p-6 rounded mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold mb-1" style="color: #0f172a;">Request Settlement</h3>
                        <p class="text-sm" style="color: #64748b;">You have {{ number_format($availableBalance, 2) }} {{ $recentTransactions->first()->currency ?? 'LKR' }} available for settlement</p>
                    </div>
                    <form action="{{ route('merchant.settlements.request') }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                            Request Settlement
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('merchant.settlements') }}" class="bg-white border border-gray-200 p-6 hover:border-gray-300 transition-colors">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold" style="color: #0f172a;">Settlements</p>
                        <p class="text-xs" style="color: #64748b;">View settlement history</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('merchant.api-keys') }}" class="bg-white border border-gray-200 p-6 hover:border-gray-300 transition-colors">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold" style="color: #0f172a;">API Keys</p>
                        <p class="text-xs" style="color: #64748b;">Manage your API credentials</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('merchant.reports') }}" class="bg-white border border-gray-200 p-6 hover:border-gray-300 transition-colors">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold" style="color: #0f172a;">Reports</p>
                        <p class="text-xs" style="color: #64748b;">View analytics & export data</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const analyticsData = @json($analytics);
    const ctx = document.getElementById('analyticsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: analyticsData.map(d => d.date),
            datasets: [{
                label: 'Revenue (LKR)',
                data: analyticsData.map(d => d.revenue),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.05)',
                tension: 0.4,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f5f9'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
