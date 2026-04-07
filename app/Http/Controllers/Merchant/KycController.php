<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\KycDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    /**
     * Show KYC upload page
     */
    public function showUploadForm()
    {
        $merchant = auth()->user();
        $documents = KycDocument::where('merchant_id', $merchant->id)->get();

        return view('merchant.kyc-upload', [
            'title' => 'KYC Verification - ProPay',
            'documents' => $documents,
        ]);
    }

    /**
     * Handle KYC document upload
     */
    public function upload(Request $request)
    {
        $request->validate([
            'document_type' => ['required', 'in:business_registration,nic,bank_details'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB max
        ]);

        $merchant = auth()->user();

        // Store file
        $file = $request->file('document');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('kyc/' . $merchant->id, $fileName, 'public');

        // Create or update KYC document record
        KycDocument::updateOrCreate(
            [
                'merchant_id' => $merchant->id,
                'document_type' => $request->document_type,
            ],
            [
                'document_url' => $path,
                'approved' => false,
            ]
        );

        return back()->with('success', 'Document uploaded successfully. Waiting for admin approval.');
    }
}
