@extends('layouts.app')

@section('content')
    <section class="pt-32 pb-16 bg-white min-h-screen">
        <div class="container-custom">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold mb-2" style="color: #0f172a;">
                        Reset Password
                    </h1>
                    <p class="text-sm" style="color: #64748b;">
                        Enter your new password below
                    </p>
                </div>

                <div class="bg-white border border-gray-200 p-8">
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="space-y-5">
                            <!-- Email (readonly) -->
                            <div>
                                <label for="email_display" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Email Address
                                </label>
                                <input type="text" 
                                       id="email_display" 
                                       value="{{ $email }}"
                                       readonly
                                       class="w-full px-4 py-2.5 border border-gray-300 bg-gray-50 text-sm">
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    New Password
                                </label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required
                                       minlength="8"
                                       placeholder="Enter new password"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('password')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password Confirmation -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Confirm New Password
                                </label>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required
                                       minlength="8"
                                       placeholder="Confirm new password"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button type="submit" 
                                        :disabled="submitting"
                                        class="w-full px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors"
                                        :class="{ 'opacity-50 cursor-not-allowed': submitting }">
                                    <span x-show="!submitting">Reset Password</span>
                                    <span x-show="submitting">Resetting...</span>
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

