<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Mail\RefundNotificationMail;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RefundController extends Controller
{
    /**
     * Request refund for a transaction
     */
    public function requestRefund(Request $request, Transaction $transaction)
    {
        // Verify transaction belongs to merchant
        if ($transaction->merchant_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if transaction is eligible for refund
        if ($transaction->status !== 'completed') {
            return back()->with('error', 'Only completed transactions can be refunded.');
        }

        // Update transaction status
        $transaction->update([
            'status' => 'refunded',
        ]);

        // Send refund notification email to customer
        if ($transaction->customer_email) {
            Mail::to($transaction->customer_email)->send(new RefundNotificationMail($transaction));
        }

        return back()->with('success', 'Refund processed successfully. Customer has been notified.');
    }
}
