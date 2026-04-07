@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50 flex items-center">
    <div class="container-custom">
        <div class="max-w-md mx-auto text-center">
            <div class="bg-white border border-gray-200 p-8">
                <div class="w-16 h-16 bg-green-50 border border-green-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold mb-4" style="color: #0f172a;">Payment Successful!</h1>
                <p class="text-sm mb-6" style="color: #64748b;">Your payment has been processed successfully.</p>
                
                <div class="bg-gray-50 border border-gray-200 p-4 mb-6 text-left rounded">
                    <div class="flex justify-between mb-2">
                        <span class="text-xs" style="color: #64748b;">Order ID:</span>
                        <span class="text-sm font-medium" style="color: #0f172a;">{{ $transaction->order_id }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-xs" style="color: #64748b;">Amount:</span>
                        <span class="text-sm font-medium" style="color: #0f172a;">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs" style="color: #64748b;">Date:</span>
                        <span class="text-sm font-medium" style="color: #0f172a;">{{ $transaction->created_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>

                <p class="text-xs mb-6" style="color: #94a3b8;">
                    A receipt has been sent to your email address.
                </p>

                <a href="{{ route('home') }}" class="inline-block px-6 py-3 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                    Return Home
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
