@extends('layouts.app')

@section('content')
<section class="pt-24 pb-16 min-h-screen bg-gray-50">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold mb-2" style="color: #0f172a;">API Keys</h1>
                <p class="text-sm" style="color: #64748b;">Manage your API credentials and webhooks</p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 p-4 mb-6 rounded">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('new_secret_key'))
                <div class="bg-yellow-50 border border-yellow-200 p-4 mb-6 rounded">
                    <p class="text-sm text-yellow-700 font-medium mb-2">⚠️ Save this secret key now. You won't be able to see it again!</p>
                    <code class="block bg-yellow-100 p-3 rounded mt-2 font-mono text-xs break-all">{{ session('new_secret_key') }}</code>
                </div>
            @endif

            <div class="bg-white border border-gray-200 p-8">
                @if($apiKey)
                    <!-- Existing API Keys -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Public Key</label>
                            <div class="flex items-center gap-2">
                                <code class="flex-1 bg-gray-50 border border-gray-200 p-3 rounded font-mono text-xs break-all" style="color: #0f172a;">{{ $apiKey->public_key }}</code>
                                <button onclick="copyToClipboard('{{ $apiKey->public_key }}')" class="px-3 py-2 text-xs font-medium border border-gray-300 rounded hover:bg-gray-50 transition-colors" style="color: #475569;">
                                    Copy
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Secret Key</label>
                            <div class="flex items-center gap-2">
                                <code class="flex-1 bg-gray-50 border border-gray-200 p-3 rounded font-mono text-xs break-all" style="color: #0f172a;">{{ substr($apiKey->secret_key, 0, 20) }}...</code>
                                <span class="text-xs px-2 py-1 bg-gray-100 border border-gray-200 rounded" style="color: #64748b;">Hidden</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium mb-2 uppercase tracking-wider" style="color: #64748b;">Webhook URL</label>
                            <form action="{{ route('merchant.api-keys.webhook') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="url" name="webhook_url" value="{{ $apiKey->webhook_url ?? '' }}" 
                                    placeholder="https://your-domain.com/webhook" 
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                                    Save
                                </button>
                            </form>
                        </div>

                        <div class="pt-6 border-t border-gray-200 flex gap-3">
                            <form action="{{ route('merchant.api-keys.regenerate-secret') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 text-sm font-medium border border-red-300 text-red-700 rounded hover:bg-red-50 transition-colors">
                                    Regenerate Keys
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- No API Keys -->
                    <div class="text-center py-12">
                        <p class="text-sm mb-6" style="color: #64748b;">You don't have any API keys yet. Generate your first set of keys to get started.</p>
                        <form action="{{ route('merchant.api-keys.generate') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition-colors">
                                Generate API Keys
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    });
}
</script>
@endsection
