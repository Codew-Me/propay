<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\Request;

class ApiKeyController extends Controller
{
    /**
     * Display API keys management page
     */
    public function index()
    {
        $merchant = auth()->user();
        $apiKey = ApiKey::where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->first();

        return view('merchant.api-keys', [
            'title' => 'API Keys - ProPay',
            'apiKey' => $apiKey,
        ]);
    }

    /**
     * Generate new API keys
     */
    public function generate(Request $request)
    {
        $merchant = auth()->user();

        // Deactivate existing keys
        ApiKey::where('merchant_id', $merchant->id)->update(['is_active' => false]);

        // Generate new keys
        $apiKey = ApiKey::create([
            'merchant_id' => $merchant->id,
            'public_key' => ApiKey::generatePublicKey(),
            'secret_key' => ApiKey::generateSecretKey(),
            'webhook_url' => $request->webhook_url,
            'is_active' => true,
        ]);

        return back()->with('success', 'API keys generated successfully!')->with('new_secret_key', $apiKey->secret_key);
    }

    /**
     * Regenerate secret key
     */
    public function regenerateSecret(Request $request)
    {
        $merchant = auth()->user();
        $apiKey = ApiKey::where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->firstOrFail();

        $apiKey->update([
            'secret_key' => ApiKey::generateSecretKey(),
        ]);

        return back()->with('success', 'Secret key regenerated successfully!')->with('new_secret_key', $apiKey->secret_key);
    }

    /**
     * Update webhook URL
     */
    public function updateWebhook(Request $request)
    {
        $request->validate([
            'webhook_url' => ['required', 'url'],
        ]);

        $merchant = auth()->user();
        $apiKey = ApiKey::where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->firstOrFail();

        $apiKey->update([
            'webhook_url' => $request->webhook_url,
        ]);

        return back()->with('success', 'Webhook URL updated successfully!');
    }
}
