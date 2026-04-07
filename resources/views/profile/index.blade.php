@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold mb-2" style="color: #0f172a;">My Profile</h1>
                <p class="text-sm" style="color: #64748b;">Manage your account and view your active packages</p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 p-4 mb-6 rounded">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Account Information -->
            <div class="bg-white border border-gray-200 p-6 rounded mb-6">
                <h2 class="text-lg font-semibold mb-4" style="color: #0f172a;">Account Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Business Name</p>
                        <p class="text-sm font-medium" style="color: #0f172a;">{{ $user->business_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Email</p>
                        <p class="text-sm font-medium" style="color: #0f172a;">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Phone</p>
                        <p class="text-sm font-medium" style="color: #0f172a;">{{ $user->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Account Status</p>
                        <span class="inline-block px-2 py-1 text-xs font-medium rounded {{ $user->status === 'approved' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Active Package -->
            @if($activeSubscription)
                <div class="bg-white border-2 border-indigo-600 p-6 rounded mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-semibold mb-1" style="color: #0f172a;">Active Package</h2>
                            <p class="text-sm" style="color: #64748b;">Your current subscription plan</p>
                        </div>
                        <span class="px-3 py-1 bg-green-50 text-green-700 text-xs font-medium rounded">Activated</span>
                    </div>
                    <div class="bg-indigo-50 border border-indigo-200 p-4 rounded">
                        <h3 class="text-xl font-bold mb-2" style="color: #0f172a;">{{ $activeSubscription->package->name }} Plan</h3>
                        <p class="text-sm mb-4" style="color: #64748b;">{{ $activeSubscription->package->description }}</p>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Transaction Fee</p>
                                <p class="text-sm font-medium" style="color: #0f172a;">
                                    {{ number_format($activeSubscription->package->transaction_fee_percentage, 2) }}%
                                    @if($activeSubscription->package->transaction_fee_fixed > 0)
                                        + ${{ number_format($activeSubscription->package->transaction_fee_fixed, 2) }}
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Monthly Limit</p>
                                <p class="text-sm font-medium" style="color: #0f172a;">
                                    {{ $activeSubscription->package->monthly_limit ? '$' . number_format($activeSubscription->package->monthly_limit, 0) : 'Unlimited' }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Features</p>
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach($activeSubscription->package->features ?? [] as $feature)
                                    <li class="flex items-start">
                                        <svg class="w-4 h-4 text-indigo-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-xs" style="color: #64748b;">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-4 pt-4 border-t border-indigo-200">
                            <p class="text-xs" style="color: #64748b;">
                                Activated on {{ $activeSubscription->activated_at->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white border border-gray-200 p-6 rounded mb-6">
                    <h2 class="text-lg font-semibold mb-2" style="color: #0f172a;">No Active Package</h2>
                    <p class="text-sm mb-4" style="color: #64748b;">You don't have an active package yet. Choose a plan to get started.</p>
                    <a href="{{ route('pricing') }}" class="inline-block px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                        View Packages
                    </a>
                </div>
            @endif

            <!-- Subscription History -->
            @if($allSubscriptions->count() > 0)
                <div class="bg-white border border-gray-200 p-6 rounded">
                    <h2 class="text-lg font-semibold mb-4" style="color: #0f172a;">Subscription History</h2>
                    <div class="space-y-3">
                        @foreach($allSubscriptions as $subscription)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded">
                                <div>
                                    <p class="text-sm font-medium" style="color: #0f172a;">{{ $subscription->package->name }} Plan</p>
                                    <p class="text-xs" style="color: #64748b;">
                                        {{ $subscription->activated_at->format('M d, Y') }} - 
                                        {{ $subscription->status === 'active' ? 'Active' : ucfirst($subscription->status) }}
                                    </p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded {{ $subscription->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-50 text-gray-700' }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

