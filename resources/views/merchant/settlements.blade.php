@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold mb-2" style="color: #0f172a;">Settlements</h1>
            <p class="text-sm" style="color: #64748b;">View your settlement history and request payouts</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 p-4 mb-6 rounded">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 p-4 mb-6 rounded">
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Available Balance Card -->
        <div class="bg-white border border-gray-200 p-6 rounded mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Available Balance</p>
                    <p class="text-3xl font-bold" style="color: #0f172a;">{{ number_format($availableBalance, 2) }} LKR</p>
                    <p class="text-xs mt-1" style="color: #64748b;">Ready for settlement</p>
                </div>
                @if($availableBalance > 0)
                    <form action="{{ route('merchant.settlements.request') }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                            Request Settlement
                        </button>
                    </form>
                @else
                    <button disabled class="px-6 py-3 text-sm font-medium text-gray-400 bg-gray-100 rounded cursor-not-allowed">
                        No Funds Available
                    </button>
                @endif
            </div>
        </div>

        <!-- Settlement History -->
        <div class="bg-white border border-gray-200 p-6 rounded">
            <h2 class="text-lg font-semibold mb-4" style="color: #0f172a;">Settlement History</h2>
            @if($settlements->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Transactions</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Gross Amount</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Fees</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Net Amount</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($settlements as $settlement)
                                <tr>
                                    <td class="px-4 py-3 text-sm" style="color: #0f172a;">{{ $settlement->created_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3 text-sm" style="color: #0f172a;">{{ $settlement->transaction_count }}</td>
                                    <td class="px-4 py-3 text-sm text-right font-medium" style="color: #0f172a;">{{ number_format($settlement->total_amount, 2) }} LKR</td>
                                    <td class="px-4 py-3 text-sm text-right" style="color: #64748b;">-{{ number_format($settlement->platform_fee, 2) }} LKR</td>
                                    <td class="px-4 py-3 text-sm text-right font-semibold" style="color: #0f172a;">{{ number_format($settlement->merchant_amount, 2) }} LKR</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-xs px-2 py-1 font-medium rounded {{ $settlement->status === 'completed' ? 'bg-green-50 text-green-700' : ($settlement->status === 'pending' ? 'bg-yellow-50 text-yellow-700' : 'bg-gray-50 text-gray-700') }}">
                                            {{ ucfirst($settlement->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $settlements->links() }}
                </div>
            @else
                <p class="text-center text-sm py-8" style="color: #64748b;">No settlements yet</p>
            @endif
        </div>
    </div>
</section>
@endsection

