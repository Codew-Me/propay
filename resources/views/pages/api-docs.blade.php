@extends('layouts.app')

@section('content')
<section class="pt-32 pb-16 bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold mb-4" style="color: #0f172a;">API Documentation</h1>
                <p class="text-lg" style="color: #64748b;">Integrate ProPay into your application</p>
            </div>

            <!-- Getting Started -->
            <div class="bg-white border border-gray-200 p-8 rounded mb-8">
                <h2 class="text-2xl font-bold mb-4" style="color: #0f172a;">Getting Started</h2>
                <ol class="list-decimal list-inside space-y-3 text-sm" style="color: #64748b;">
                    <li>Sign up for a ProPay account and purchase a package</li>
                    <li>Go to your dashboard and generate API keys</li>
                    <li>Use your Public Key and Secret Key to authenticate API requests</li>
                    <li>Create payment sessions using the API</li>
                    <li>Redirect customers to the checkout URL</li>
                </ol>
            </div>

            <!-- Create Payment Endpoint -->
            <div class="bg-white border border-gray-200 p-8 rounded mb-8">
                <h2 class="text-2xl font-bold mb-4" style="color: #0f172a;">Create Payment</h2>
                <p class="text-sm mb-4" style="color: #64748b;">Create a payment session and get a checkout URL for your customer.</p>
                
                <div class="bg-gray-50 border border-gray-200 p-4 rounded mb-4">
                    <p class="text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Endpoint</p>
                    <code class="text-sm" style="color: #0f172a;">POST {{ url('/api/create-payment') }}</code>
                </div>

                <div class="mb-4">
                    <p class="text-sm font-medium mb-2" style="color: #0f172a;">Headers</p>
                    <div class="bg-gray-50 border border-gray-200 p-4 rounded">
                        <pre class="text-xs" style="color: #0f172a;">X-Public-Key: your_public_key
X-Secret-Key: your_secret_key
Content-Type: application/json</pre>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-sm font-medium mb-2" style="color: #0f172a;">Request Body</p>
                    <div class="bg-gray-50 border border-gray-200 p-4 rounded">
                        <pre class="text-xs" style="color: #0f172a;">{
  "amount": 1000.00,
  "currency": "LKR",
  "order_id": "ORD-12345",
  "customer_email": "customer@example.com",
  "customer_name": "John Doe"
}</pre>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-sm font-medium mb-2" style="color: #0f172a;">Response (Success)</p>
                    <div class="bg-gray-50 border border-gray-200 p-4 rounded">
                        <pre class="text-xs" style="color: #0f172a;">{
  "success": true,
  "data": {
    "transaction_id": 123,
    "order_id": "ORD-12345",
    "amount": 1000.00,
    "currency": "LKR",
    "checkout_url": "{{ url('/checkout/...') }}",
    "status": "pending"
  }
}</pre>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 p-4 rounded">
                    <p class="text-xs font-medium mb-1" style="color: #1e40af;">💡 Integration Example</p>
                    <p class="text-xs" style="color: #64748b;">Redirect your customer to the <code class="bg-blue-100 px-1 rounded">checkout_url</code> from the response. After payment, the customer will be redirected to a success page, and a webhook will be sent to your configured webhook URL.</p>
                </div>
            </div>

            <!-- Webhooks -->
            <div class="bg-white border border-gray-200 p-8 rounded mb-8">
                <h2 class="text-2xl font-bold mb-4" style="color: #0f172a;">Webhooks</h2>
                <p class="text-sm mb-4" style="color: #64748b;">ProPay will send webhook notifications to your configured webhook URL when payment events occur.</p>
                
                <div class="mb-4">
                    <p class="text-sm font-medium mb-2" style="color: #0f172a;">Webhook Events</p>
                    <ul class="list-disc list-inside space-y-2 text-sm" style="color: #64748b;">
                        <li><code class="bg-gray-100 px-1 rounded">payment.completed</code> - Payment was successful</li>
                        <li><code class="bg-gray-100 px-1 rounded">payment.failed</code> - Payment failed</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <p class="text-sm font-medium mb-2" style="color: #0f172a;">Webhook Payload</p>
                    <div class="bg-gray-50 border border-gray-200 p-4 rounded">
                        <pre class="text-xs" style="color: #0f172a;">{
  "event": "payment.completed",
  "transaction": {
    "id": 123,
    "order_id": "ORD-12345",
    "amount": 1000.00,
    "fee_amount": 29.30,
    "net_amount": 970.70,
    "currency": "LKR",
    "status": "completed",
    "payment_method": "card",
    "created_at": "2026-03-04T10:00:00.000000Z"
  }
}</pre>
                    </div>
                </div>
            </div>

            <!-- Fee Calculation -->
            <div class="bg-white border border-gray-200 p-8 rounded mb-8">
                <h2 class="text-2xl font-bold mb-4" style="color: #0f172a;">Fee Calculation</h2>
                <p class="text-sm mb-4" style="color: #64748b;">Transaction fees are calculated based on your active package:</p>
                
                <div class="space-y-4">
                    <div class="border border-gray-200 p-4 rounded">
                        <h3 class="text-sm font-semibold mb-2" style="color: #0f172a;">Basic Plan</h3>
                        <p class="text-xs" style="color: #64748b;">Fee = (Amount × 2.9%) + $0.30</p>
                        <p class="text-xs mt-1" style="color: #64748b;">Example: 1,000 LKR → Fee: 29.30 LKR → Net: 970.70 LKR</p>
                    </div>
                    <div class="border border-gray-200 p-4 rounded">
                        <h3 class="text-sm font-semibold mb-2" style="color: #0f172a;">Standard Plan</h3>
                        <p class="text-xs" style="color: #64748b;">Fee = (Amount × 2.5%) + $0.30</p>
                        <p class="text-xs mt-1" style="color: #64748b;">Example: 1,000 LKR → Fee: 25.30 LKR → Net: 974.70 LKR</p>
                    </div>
                    <div class="border border-gray-200 p-4 rounded">
                        <h3 class="text-sm font-semibold mb-2" style="color: #0f172a;">Premium Plan</h3>
                        <p class="text-xs" style="color: #64748b;">Custom pricing - Contact us for details</p>
                    </div>
                </div>
            </div>

            <!-- How It Works -->
            <div class="bg-indigo-50 border border-indigo-200 p-8 rounded">
                <h2 class="text-2xl font-bold mb-4" style="color: #0f172a;">How It Works</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-sm font-semibold">1</div>
                        <div>
                            <h3 class="text-sm font-semibold mb-1" style="color: #0f172a;">Customer initiates payment in your app</h3>
                            <p class="text-xs" style="color: #64748b;">Customer clicks "Pay" on your website/app</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-sm font-semibold">2</div>
                        <div>
                            <h3 class="text-sm font-semibold mb-1" style="color: #0f172a;">Your app calls ProPay API</h3>
                            <p class="text-xs" style="color: #64748b;">Send POST request to <code class="bg-indigo-100 px-1 rounded">/api/create-payment</code> with amount, order_id, etc.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-sm font-semibold">3</div>
                        <div>
                            <h3 class="text-sm font-semibold mb-1" style="color: #0f172a;">Redirect customer to checkout</h3>
                            <p class="text-xs" style="color: #64748b;">ProPay returns a <code class="bg-indigo-100 px-1 rounded">checkout_url</code> - redirect customer there</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-sm font-semibold">4</div>
                        <div>
                            <h3 class="text-sm font-semibold mb-1" style="color: #0f172a;">Customer completes payment</h3>
                            <p class="text-xs" style="color: #64748b;">Customer enters card details and pays on ProPay's secure checkout page</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-sm font-semibold">5</div>
                        <div>
                            <h3 class="text-sm font-semibold mb-1" style="color: #0f172a;">Transaction appears in your dashboard</h3>
                            <p class="text-xs" style="color: #64748b;">Transaction shows in ProPay dashboard with fee breakdown. Webhook sent to your server.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-sm font-semibold">6</div>
                        <div>
                            <h3 class="text-sm font-semibold mb-1" style="color: #0f172a;">Request settlement</h3>
                            <p class="text-xs" style="color: #64748b;">Net amount (after fees) is available for settlement. Request payout to your bank account.</p>
                        </div>
                    </div>
                </div>
            </div>

            @auth
                <div class="mt-8 text-center">
                    <a href="{{ route('merchant.api-keys') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                        Get Your API Keys
                    </a>
                </div>
            @else
                <div class="mt-8 text-center">
                    <a href="{{ route('register') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                        Sign Up to Get Started
                    </a>
                </div>
            @endauth
        </div>
    </div>
</section>
@endsection

