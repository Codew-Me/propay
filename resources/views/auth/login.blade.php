@extends('layouts.app')

@section('content')
    <section class="pt-32 pb-16 bg-white min-h-screen">
        <div class="container-custom">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold mb-2" style="color: #0f172a;">
                        Welcome Back
                    </h1>
                    <p class="text-sm" style="color: #64748b;">
                        Login to your ProPay account
                    </p>
                </div>

                <div class="bg-white border border-gray-200 p-8">
                    <form action="{{ route('login') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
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

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Password
                                </label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required
                                       placeholder="Enter your password"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('password')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           id="remember" 
                                           name="remember"
                                           class="w-4 h-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <label for="remember" class="ml-2 text-sm" style="color: #64748b;">
                                        Remember me
                                    </label>
                                </div>
                                <a href="{{ route('password.forgot') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                                    Forgot Password?
                                </a>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button type="submit" 
                                        :disabled="submitting"
                                        class="w-full px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors"
                                        :class="{ 'opacity-50 cursor-not-allowed': submitting }">
                                    <span x-show="!submitting">Login</span>
                                    <span x-show="submitting">Logging in...</span>
                                </button>
                            </div>

                            <!-- Register Link -->
                            <div class="text-center pt-2">
                                <p class="text-sm" style="color: #64748b;">
                                    Don't have an account? 
                                    <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                                        Sign Up
                                    </a>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
