<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    /**
     * Purchase a package
     */
    public function purchase(Request $request, $packageSlug)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to purchase a package.');
        }

        $package = Package::where('slug', $packageSlug)->where('is_active', true)->firstOrFail();

        // Check if user already has an active subscription
        $activeSubscription = $user->activeSubscription;
        if ($activeSubscription && $activeSubscription->package_id === $package->id) {
            return redirect()->route('pricing')->with('info', 'You already have an active ' . $package->name . ' subscription.');
        }

        // For Premium (custom pricing), redirect to contact
        if ($package->slug === 'premium') {
            return redirect()->route('contact')->with('info', 'Please contact us for Premium plan pricing.');
        }

        // For free packages (Basic), activate immediately
        if ($package->setup_fee == 0 && $package->monthly_fee == 0) {
            // Cancel any existing active subscriptions
            \App\Models\Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);

            // Create new subscription immediately
            \App\Models\Subscription::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'status' => 'active',
                'activated_at' => now(),
                'expires_at' => null,
            ]);

            return redirect()->route('profile')->with('success', $package->name . ' package activated successfully!');
        }

        // For paid packages (Standard), create transaction and redirect to checkout
        $activationFee = $package->setup_fee ?? 0;
        if ($package->slug === 'standard' && $activationFee == 0) {
            $activationFee = 99.00; // Default $99 setup fee for Standard
        }

        // Create a transaction for package purchase
        $transaction = Transaction::create([
            'merchant_id' => $user->id,
            'order_id' => 'PKG-' . strtoupper(Str::random(10)),
            'amount' => $activationFee,
            'currency' => 'USD',
            'status' => 'pending',
            'customer_email' => $user->email,
            'customer_name' => $user->business_name ?? $user->owner_name ?? $user->email,
        ]);

        // Generate checkout URL
        $token = encrypt($transaction->id);
        $checkoutUrl = route('checkout', ['token' => $token, 'package' => $package->id]);

        return redirect($checkoutUrl)->with('package_id', $package->id);
    }

    /**
     * Activate package after payment
     */
    public function activate(Request $request, $transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);
        
        if ($transaction->status !== 'completed') {
            return redirect()->route('pricing')->with('error', 'Payment not completed.');
        }

        $packageId = $request->input('package_id');
        if (!$packageId) {
            return redirect()->route('pricing')->with('error', 'Package not specified.');
        }

        $package = Package::findOrFail($packageId);
        $user = $transaction->merchant;

        // Cancel any existing active subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        // Create new subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'activated_at' => now(),
            'expires_at' => null, // No expiration for now
            'transaction_id' => $transaction->id,
        ]);

        return redirect()->route('profile')->with('success', $package->name . ' package activated successfully!');
    }
}
