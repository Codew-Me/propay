@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-2xl md:text-3xl font-bold mb-2" style="color: #0f172a;">Complete Payment</h1>
                <p class="text-sm" style="color: #64748b;">Order #{{ $transaction->order_id }}</p>
            </div>

            <div class="bg-white border border-gray-200 p-8">
                <!-- Order Summary -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    @if(isset($package))
                        <div class="mb-4 p-4 bg-indigo-50 border border-indigo-200 rounded">
                            <p class="text-xs font-medium mb-1 uppercase tracking-wider" style="color: #64748b;">Package Purchase</p>
                            <p class="text-lg font-semibold" style="color: #0f172a;">{{ $package->name }} Plan</p>
                        </div>
                    @endif
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm" style="color: #64748b;">Amount:</span>
                        <span class="text-xl font-bold" style="color: #0f172a;">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm" style="color: #64748b;">Merchant:</span>
                        <span class="text-sm font-medium" style="color: #0f172a;">{{ $transaction->merchant->business_name }}</span>
                    </div>
                </div>

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 p-4 mb-6 rounded">
                        <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                @endif

                <!-- Payment Form -->
                <form action="{{ route('checkout.process', $token) }}" method="POST">
                    @csrf
                    @if(isset($package))
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                    @endif
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #0f172a;">Card Number</label>
                            <input type="text" name="card_number" value="4242 4242 4242 4242" required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                placeholder="1234 5678 9012 3456">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #0f172a;">Expiry Month</label>
                                <input type="number" name="expiry_month" value="12" min="1" max="12" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                    placeholder="MM">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #0f172a;">Expiry Year</label>
                                <input type="number" name="expiry_year" value="{{ date('Y') + 1 }}" min="{{ date('Y') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                    placeholder="YYYY">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #0f172a;">CVV</label>
                            <input type="text" name="cvv" value="123" required maxlength="4"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                placeholder="123">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #0f172a;">Cardholder Name</label>
                            <input type="text" name="cardholder_name" value="John Doe" required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                placeholder="John Doe">
                        </div>

                        <button type="submit" class="w-full px-4 py-3 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                            Pay {{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

