@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-2xl md:text-3xl font-bold mb-2" style="color: #0f172a;">
                    KYC Verification
                </h1>
                <p class="text-sm" style="color: #64748b;">
                    Please upload the required documents to complete your verification
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 p-4 mb-6 rounded">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white border border-gray-200 p-8">
                <div class="space-y-6">
                    <!-- Business Registration Document -->
                    <form action="{{ route('kyc.upload') }}" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-gray-300 rounded p-6">
                        @csrf
                        <input type="hidden" name="document_type" value="business_registration">
                        <label class="block text-sm font-medium mb-3" style="color: #0f172a;">
                            Business Registration Document
                        </label>
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required class="w-full mb-3 text-sm">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                            Upload Document
                        </button>
                    </form>

                    <!-- NIC/ID Document -->
                    <form action="{{ route('kyc.upload') }}" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-gray-300 rounded p-6">
                        @csrf
                        <input type="hidden" name="document_type" value="nic">
                        <label class="block text-sm font-medium mb-3" style="color: #0f172a;">
                            NIC/ID Document
                        </label>
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required class="w-full mb-3 text-sm">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                            Upload Document
                        </button>
                    </form>

                    <!-- Bank Details Document -->
                    <form action="{{ route('kyc.upload') }}" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-gray-300 rounded p-6">
                        @csrf
                        <input type="hidden" name="document_type" value="bank_details">
                        <label class="block text-sm font-medium mb-3" style="color: #0f172a;">
                            Bank Details Document
                        </label>
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required class="w-full mb-3 text-sm">
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                            Upload Document
                        </button>
                    </form>
                </div>

                <!-- KYC Status -->
                @if(auth()->user()->kycDocuments->count() > 0)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-sm font-semibold mb-4" style="color: #0f172a;">Uploaded Documents</h3>
                        <div class="space-y-3">
                            @foreach(auth()->user()->kycDocuments as $doc)
                                <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded">
                                    <span class="text-sm" style="color: #0f172a;">{{ ucfirst(str_replace('_', ' ', $doc->document_type)) }}</span>
                                    <span class="text-xs px-2 py-1 rounded {{ $doc->approved ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-yellow-50 text-yellow-700 border border-yellow-200' }}">
                                        {{ $doc->approved ? 'Approved' : 'Pending' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
