@extends('layouts.app')

@section('content')
    <section class="pt-32 pb-16 bg-white min-h-screen">
        <div class="container-custom">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold mb-2" style="color: #0f172a;">
                        Forgot Password
                    </h1>
                    <p class="text-sm" style="color: #64748b;">
                        Enter your email address and we'll send you a link to reset your password
                    </p>
                </div>

                <div class="bg-white border border-gray-200 p-8">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-sm text-green-700">
                            {{ session('success') }}
                            @if(str_contains(session('success'), 'storage/logs'))
                                <div class="mt-2 p-2 bg-white rounded border border-green-300">
                                    <strong>Reset URL:</strong><br>
                                    <a href="{{ session('reset_url') }}" class="text-indigo-600 hover:underline break-all">{{ session('reset_url') ?? route('password.reset', 'TOKEN') }}</a>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700">
                            {{ session('error') }}
                            @if(session('reset_url'))
                                <div class="mt-3 p-3 bg-white rounded border border-red-300">
                                    <strong class="text-xs text-gray-600">For Testing Only - Reset URL:</strong><br>
                                    <a href="{{ session('reset_url') }}" class="text-indigo-600 hover:underline break-all text-xs">{{ session('reset_url') }}</a>
                                    <p class="text-xs text-gray-500 mt-1">Copy this link if mail is not configured properly.</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <form action="{{ route('password.email') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="space-y-5">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Email Address
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required
                                       value="{{ old('email') }}"
                                       autofocus
                                       placeholder="Enter your email"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button type="submit" 
                                        :disabled="submitting"
                                        class="w-full px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors"
                                        :class="{ 'opacity-50 cursor-not-allowed': submitting }">
                                    <span x-show="!submitting">Send Password Reset Link</span>
                                    <span x-show="submitting">Sending...</span>
                                </button>
                            </div>

                            <!-- Back to Login -->
                            <div class="text-center pt-2">
                                <a href="{{ route('login') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                                    ← Back to Login
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

