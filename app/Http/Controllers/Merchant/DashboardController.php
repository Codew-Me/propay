<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display merchant dashboard
     */
    public function index()
    {
        $merchant = auth()->user();

        // Get merchant's active package with package relationship loaded
        $activeSubscription = \App\Models\Subscription::where('user_id', $merchant->id)
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->with('package')
            ->latest()
            ->first();
        
        $package = $activeSubscription ? $activeSubscription->package : null;

        // Get statistics
        $totalTransactions = Transaction::where('merchant_id', $merchant->id)->count();
        $totalRevenue = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->sum('amount');
        $totalFees = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->sum('fee_amount');
        $pendingSettlements = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->where('is_settled', false)
            ->sum('net_amount');
        $availableBalance = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->where('is_settled', false)
            ->sum('net_amount');

        // Get transaction analytics (last 30 days)
        $analytics = Transaction::where('merchant_id', $merchant->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(CASE WHEN status = "completed" THEN amount ELSE 0 END) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Recent transactions
        $recentTransactions = Transaction::where('merchant_id', $merchant->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('merchant.dashboard', [
            'title' => 'Merchant Dashboard - ProPay',
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'totalFees' => $totalFees,
            'pendingSettlements' => $pendingSettlements,
            'availableBalance' => $availableBalance,
            'package' => $package,
            'analytics' => $analytics,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
