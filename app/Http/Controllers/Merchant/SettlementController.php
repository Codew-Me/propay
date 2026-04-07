<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Settlement;
use App\Models\Transaction;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    /**
     * Display settlement history
     */
    public function index()
    {
        $merchant = auth()->user();
        
        $settlements = Settlement::where('merchant_id', $merchant->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $availableBalance = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->where('is_settled', false)
            ->sum('net_amount');

        return view('merchant.settlements', [
            'title' => 'Settlements - ProPay',
            'settlements' => $settlements,
            'availableBalance' => $availableBalance,
        ]);
    }

    /**
     * Request settlement
     */
    public function request()
    {
        $merchant = auth()->user();

        $unsettledTransactions = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->where('is_settled', false)
            ->get();

        if ($unsettledTransactions->isEmpty()) {
            return back()->with('error', 'No funds available for settlement.');
        }

        $totalAmount = $unsettledTransactions->sum('amount');
        $totalFees = $unsettledTransactions->sum('fee_amount');
        $merchantAmount = $unsettledTransactions->sum('net_amount');

        // Create settlement request
        $settlement = Settlement::create([
            'merchant_id' => $merchant->id,
            'total_amount' => $totalAmount,
            'platform_fee' => $totalFees,
            'merchant_amount' => $merchantAmount,
            'transaction_count' => $unsettledTransactions->count(),
            'status' => 'pending',
        ]);

        // Mark transactions as settled
        Transaction::whereIn('id', $unsettledTransactions->pluck('id'))
            ->update([
                'is_settled' => true,
                'settled_at' => now(),
            ]);

        return back()->with('success', 'Settlement request submitted! Your funds will be processed within 1-3 business days.');
    }
}

