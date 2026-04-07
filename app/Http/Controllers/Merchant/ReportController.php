<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports page
     */
    public function index(Request $request)
    {
        $merchant = auth()->user();

        $query = Transaction::where('merchant_id', $merchant->id);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(50);

        // Monthly revenue chart data (net amount)
        $monthlyRevenue = Transaction::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(amount) as gross_revenue'),
                DB::raw('SUM(COALESCE(fee_amount, 0)) as total_fees'),
                DB::raw('SUM(COALESCE(net_amount, amount)) as net_revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('merchant.reports', [
            'title' => 'Reports & Analytics - ProPay',
            'transactions' => $transactions,
            'monthlyRevenue' => $monthlyRevenue,
        ]);
    }

    /**
     * Export transactions to CSV
     */
    public function export(Request $request)
    {
        $merchant = auth()->user();

        $query = Transaction::where('merchant_id', $merchant->id);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $filename = 'transactions_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Order ID', 'Gross Amount', 'Fee Amount', 'Net Amount', 'Currency', 'Status', 'Customer Email', 'Date']);

            // Data rows
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->order_id,
                    $transaction->amount,
                    $transaction->fee_amount ?? 0,
                    $transaction->net_amount ?? $transaction->amount,
                    $transaction->currency,
                    $transaction->status,
                    $transaction->customer_email ?? 'N/A',
                    $transaction->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
