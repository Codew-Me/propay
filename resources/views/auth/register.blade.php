@extends('layouts.app')

@section('content')
    <section class="pt-32 pb-16 bg-white min-h-screen">
        <div class="container-custom">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold mb-2" style="color: #0f172a;">
                        Create Your Account
                    </h1>
                    <p class="text-sm" style="color: #64748b;">
                        Start accepting payments in minutes
                    </p>
                </div>

                <div class="bg-white border border-gray-200 p-8">
                    <form action="{{ route('register') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="space-y-4">
                            <!-- Business Name -->
                            <div>
                                <label for="business_name" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Business Name *
                                </label>
                                <input type="text" 
                                       id="business_name" 
                                       name="business_name" 
                                       required
                                       value="{{ old('business_name') }}"
                                       placeholder="Enter your business name"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('business_name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Owner Name -->
                            <div>
                                <label for="owner_name" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Owner Name *
                                </label>
                                <input type="text" 
                                       id="owner_name" 
                                       name="owner_name" 
                                       required
                                       value="{{ old('owner_name') }}"
                                       placeholder="Enter owner's full name"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('owner_name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Email Address *
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Phone Number *
                                </label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       required
                                       value="{{ old('phone') }}"
                                       placeholder="Enter your phone number"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Business Type -->
                            <div>
                                <label for="business_type" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Business Type *
                                </label>
                                <select id="business_type" 
                                        name="business_type" 
                                        required
                                        class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                    <option value="">Select Business Type</option>
                                    <option value="E-commerce" {{ old('business_type') == 'E-commerce' ? 'selected' : '' }}>E-commerce</option>
                                    <option value="SaaS" {{ old('business_type') == 'SaaS' ? 'selected' : '' }}>SaaS</option>
                                    <option value="Retail" {{ old('business_type') == 'Retail' ? 'selected' : '' }}>Retail</option>
                                    <option value="Services" {{ old('business_type') == 'Services' ? 'selected' : '' }}>Services</option>
                                    <option value="Other" {{ old('business_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('business_type')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Password *
                                </label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required
                                       minlength="8"
                                       placeholder="Create a password (min. 8 characters)"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                                <p class="mt-1 text-xs text-gray-500">Minimum 8 characters</p>
                                @error('password')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium mb-2" style="color: #0f172a;">
                                    Confirm Password *
                                </label>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required
                                       minlength="8"
                                       placeholder="Confirm your password"
                                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button type="submit" 
                                        :disabled="submitting"
                                        class="w-full px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors"
                                        :class="{ 'opacity-50 cursor-not-allowed': submitting }">
                                    <span x-show="!submitting">Create Account</span>
                                    <span x-show="submitting">Creating Account...</span>
                                </button>
                            </div>

                            <!-- Login Link -->
                            <div class="text-center pt-2">
                                <p class="text-sm" style="color: #64748b;">
                                    Already have an account? 
                                    <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                                        Login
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
