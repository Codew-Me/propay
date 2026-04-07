@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold mb-2" style="color: #0f172a;">Reports & Analytics</h1>
            <p class="text-sm" style="color: #64748b;">View and export your transaction data</p>
        </div>

        <!-- Filters -->
        <div class="bg-white border border-gray-200 p-6 mb-6">
            <form action="{{ route('merchant.reports') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Start Date</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">End Date</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">All</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Export Button -->
        <div class="mb-6 flex justify-end">
            <a href="{{ route('merchant.reports.export', request()->all()) }}" 
               class="px-4 py-2 text-sm font-medium border border-gray-300 rounded hover:bg-gray-50 transition-colors" style="color: #475569;">
                Export CSV
            </a>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Order ID</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Gross Amount</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Fee</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Net Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider" style="color: #64748b;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="px-4 py-3 text-sm" style="color: #0f172a;">{{ $transaction->order_id }}</td>
                                <td class="px-4 py-3 text-sm text-right font-medium" style="color: #0f172a;">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</td>
                                <td class="px-4 py-3 text-sm text-right" style="color: #64748b;">{{ $transaction->fee_amount > 0 ? '-' . number_format($transaction->fee_amount, 2) : '0.00' }} {{ $transaction->currency }}</td>
                                <td class="px-4 py-3 text-sm text-right font-semibold" style="color: #0f172a;">{{ number_format($transaction->net_amount ?? $transaction->amount, 2) }} {{ $transaction->currency }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="text-xs px-2 py-1 font-medium rounded
                                        @if($transaction->status === 'completed') bg-green-50 text-green-700 border border-green-200
                                        @elseif($transaction->status === 'pending') bg-yellow-50 text-yellow-700 border border-yellow-200
                                        @elseif($transaction->status === 'failed') bg-red-50 text-red-700 border border-red-200
                                        @else bg-gray-50 text-gray-700 border border-gray-200
                                        @endif">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm" style="color: #0f172a;">{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    @if($transaction->status === 'completed')
                                        <form action="{{ route('merchant.transactions.refund', $transaction->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">
                                                Request Refund
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-sm" style="color: #64748b;">No transactions found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
