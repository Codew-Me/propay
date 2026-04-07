<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\Transaction;
use App\Mail\PaymentReceiptMail;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Create payment session
     */
    public function createPayment(Request $request)
    {
        // Validate API key
        $apiKey = ApiKey::where('public_key', $request->header('X-Public-Key'))
            ->where('secret_key', $request->header('X-Secret-Key'))
            ->where('is_active', true)
            ->first();

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API credentials',
            ], 401);
        }

        // Validate request
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'order_id' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email'],
            'customer_name' => ['nullable', 'string', 'max:255'],
        ]);

        // Check if order_id already exists
        if (Transaction::where('order_id', $validated['order_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Order ID already exists',
            ], 400);
        }

        // Create transaction
        $transaction = Transaction::create([
            'merchant_id' => $apiKey->merchant_id,
            'order_id' => $validated['order_id'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'status' => 'pending',
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_name' => $validated['customer_name'] ?? null,
        ]);

        // Generate checkout URL
        $checkoutUrl = route('checkout', ['token' => encrypt($transaction->id)]);

        return response()->json([
            'success' => true,
            'data' => [
                'transaction_id' => $transaction->id,
                'order_id' => $transaction->order_id,
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'checkout_url' => $checkoutUrl,
                'status' => $transaction->status,
            ],
        ], 201);
    }

    /**
     * Show hosted checkout page
     */
    public function checkout(Request $request, $token)
    {
        try {
            $transactionId = decrypt($token);
            $transaction = Transaction::findOrFail($transactionId);

            if ($transaction->status !== 'pending') {
                return redirect()->route('home')->with('error', 'This payment has already been processed.');
            }

            $packageId = $request->input('package');
            $package = null;
            if ($packageId) {
                $package = \App\Models\Package::find($packageId);
            }

            return view('checkout', [
                'title' => 'Complete Payment - ProPay',
                'transaction' => $transaction,
                'package' => $package,
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Invalid payment link.');
        }
    }

    /**
     * Process payment
     */
    public function processPayment(Request $request, $token)
    {
        try {
            $transactionId = decrypt($token);
            $transaction = Transaction::findOrFail($transactionId);

            if ($transaction->status !== 'pending') {
                return back()->with('error', 'This payment has already been processed.');
            }

            // Check if Stripe is configured
            $stripeSecret = config('services.stripe.secret');
            
            if ($stripeSecret) {
                // REAL PAYMENT: Use Stripe
                $request->validate([
                    'card_number' => ['required', 'string'],
                    'expiry_month' => ['required', 'numeric', 'between:1,12'],
                    'expiry_year' => ['required', 'numeric', 'min:' . date('Y')],
                    'cvv' => ['required', 'string', 'min:3', 'max:4'],
                    'cardholder_name' => ['nullable', 'string', 'max:255'],
                ]);

                $stripeService = new StripeService();
                $paymentResult = $stripeService->chargeCard(
                    $transaction->amount,
                    $transaction->currency,
                    null, // No token, will create from card details
                    'Payment for Order #' . $transaction->order_id,
                    [
                        'order_id' => $transaction->order_id,
                        'merchant_id' => $transaction->merchant_id,
                        'transaction_id' => $transaction->id,
                    ],
                    [
                        'number' => $request->card_number,
                        'exp_month' => $request->expiry_month,
                        'exp_year' => $request->expiry_year,
                        'cvc' => $request->cvv,
                        'name' => $request->cardholder_name ?? '',
                    ]
                );
            } else {
                // SIMULATION: Fallback if Stripe not configured
                return $this->processSimulatedPayment($request, $transaction);
            }

            if ($paymentResult['success']) {
                // Calculate fees based on merchant's package
                $merchant = $transaction->merchant;
                $activeSubscription = $merchant->activeSubscription;
                
                $feeAmount = 0;
                $netAmount = $transaction->amount;
                
                if ($activeSubscription && $activeSubscription->package) {
                    $package = $activeSubscription->package;
                    // Calculate fee: percentage + fixed
                    $percentageFee = ($transaction->amount * $package->transaction_fee_percentage) / 100;
                    $fixedFee = $package->transaction_fee_fixed;
                    $feeAmount = $percentageFee + $fixedFee;
                    $netAmount = $transaction->amount - $feeAmount;
                } else {
                    // Default fee if no package (shouldn't happen, but safety)
                    $feeAmount = ($transaction->amount * 2.9) / 100 + 0.30;
                    $netAmount = $transaction->amount - $feeAmount;
                }

                // Payment successful - REAL payment processed!
                $transaction->update([
                    'status' => 'completed',
                    'payment_method' => $paymentResult['payment_method'] ?? 'card',
                    'payment_gateway_id' => $paymentResult['charge_id'], // Stripe charge ID
                    'fee_amount' => $feeAmount,
                    'net_amount' => $netAmount,
                ]);

                // Send receipt email
                if ($transaction->customer_email) {
                    Mail::to($transaction->customer_email)->send(new PaymentReceiptMail($transaction));
                }

                // Trigger webhook
                $this->triggerWebhook($transaction, 'payment.completed');

                // Check if this is a package purchase
                $packageId = $request->input('package_id');
                if ($packageId) {
                    // Activate package
                    $packageController = new \App\Http\Controllers\PackageController();
                    return $packageController->activate($request, $transaction->id);
                }

                return redirect()->route('payment.success', ['token' => $token])
                    ->with('success', 'Payment processed successfully!');
            } else {
                // Payment failed - REAL decline from Stripe
                $transaction->update([
                    'status' => 'failed',
                    'failure_reason' => $paymentResult['error'] ?? 'Payment declined',
                    'payment_gateway_id' => null,
                ]);

                // Trigger webhook
                $this->triggerWebhook($transaction, 'payment.failed');

                return back()->with('error', $paymentResult['error'] ?? 'Payment failed. Please try again.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred processing your payment.');
        }
    }

    /**
     * Payment success page
     */
    public function success($token)
    {
        try {
            $transactionId = decrypt($token);
            $transaction = Transaction::with('merchant')->findOrFail($transactionId);

            return view('payment-success', [
                'title' => 'Payment Successful - ProPay',
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Invalid payment link.');
        }
    }

    /**
     * Trigger webhook to merchant
     */
    private function triggerWebhook(Transaction $transaction, string $event)
    {
        $apiKey = ApiKey::where('merchant_id', $transaction->merchant_id)
            ->where('is_active', true)
            ->first();

        if (!$apiKey || !$apiKey->webhook_url) {
            return;
        }

        try {
            Http::post($apiKey->webhook_url, [
                'event' => $event,
                'transaction' => [
                    'id' => $transaction->id,
                    'order_id' => $transaction->order_id,
                    'amount' => $transaction->amount,
                    'fee_amount' => $transaction->fee_amount ?? 0,
                    'net_amount' => $transaction->net_amount ?? $transaction->amount,
                    'currency' => $transaction->currency,
                    'status' => $transaction->status,
                    'payment_method' => $transaction->payment_method,
                    'created_at' => $transaction->created_at->toISOString(),
                ],
            ]);
        } catch (\Exception $e) {
            // Log webhook failure
            \Log::error('Webhook failed: ' . $e->getMessage());
        }
    }

    /**
     * Fallback: Simulate payment if Stripe not configured
     */
    private function processSimulatedPayment(Request $request, Transaction $transaction)
    {
        // Validate card fields for simulation
        $request->validate([
            'card_number' => ['required', 'string'],
            'expiry_month' => ['required', 'numeric', 'between:1,12'],
            'expiry_year' => ['required', 'numeric', 'min:' . date('Y')],
            'cvv' => ['required', 'string', 'min:3', 'max:4'],
            'cardholder_name' => ['nullable', 'string', 'max:255'],
        ]);

        // Simulate payment processing (90% success rate)
        $success = (rand(1, 100) <= 90);

        if ($success) {
            // Calculate fees based on merchant's package
            $merchant = $transaction->merchant;
            $activeSubscription = $merchant->activeSubscription;
            
            $feeAmount = 0;
            $netAmount = $transaction->amount;
            
            if ($activeSubscription && $activeSubscription->package) {
                $package = $activeSubscription->package;
                $percentageFee = ($transaction->amount * $package->transaction_fee_percentage) / 100;
                $fixedFee = $package->transaction_fee_fixed;
                $feeAmount = $percentageFee + $fixedFee;
                $netAmount = $transaction->amount - $feeAmount;
            } else {
                $feeAmount = ($transaction->amount * 2.9) / 100 + 0.30;
                $netAmount = $transaction->amount - $feeAmount;
            }

            $transaction->update([
                'status' => 'completed',
                'payment_method' => 'card',
                'fee_amount' => $feeAmount,
                'net_amount' => $netAmount,
            ]);

            if ($transaction->customer_email) {
                Mail::to($transaction->customer_email)->send(new PaymentReceiptMail($transaction));
            }

            $this->triggerWebhook($transaction, 'payment.completed');

            return redirect()->route('payment.success', ['token' => encrypt($transaction->id)])
                ->with('success', 'Payment processed successfully! (Simulated)');
        } else {
            $transaction->update([
                'status' => 'failed',
                'failure_reason' => 'Payment simulation failed',
            ]);

            $this->triggerWebhook($transaction, 'payment.failed');

            return back()->with('error', 'Payment failed. Please try again.');
        }
    }
}
