@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="container-custom text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4" style="color: #0f172a;">
                Get in Touch
            </h1>
            <p class="text-lg max-w-2xl mx-auto" style="color: #64748b;">
                Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 bg-gray-50">
        <div class="container-custom max-w-4xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Information -->
                <div>
                    <h2 class="text-2xl font-bold mb-6" style="color: #0f172a;">Contact Information</h2>
                    <p class="text-sm mb-8" style="color: #64748b;">
                        Whether you have a question about our services, need technical support, or want to discuss a custom solution, we're here to help.
                    </p>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-semibold mb-1 text-sm" style="color: #0f172a;">Email</h3>
                                <p class="text-sm" style="color: #64748b;">hello@propay.com</p>
                                <p class="text-sm" style="color: #64748b;">support@propay.com</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-semibold mb-1 text-sm" style="color: #0f172a;">Phone</h3>
                                <p class="text-sm" style="color: #64748b;">+1 (555) 123-4567</p>
                                <p class="text-xs" style="color: #94a3b8;">Mon-Fri 9am-6pm EST</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-semibold mb-1 text-sm" style="color: #0f172a;">Address</h3>
                                <p class="text-sm" style="color: #64748b;">123 Payment Street</p>
                                <p class="text-sm" style="color: #64748b;">San Francisco, CA 94105</p>
                                <p class="text-sm" style="color: #64748b;">United States</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <div class="bg-white border border-gray-200 p-8">
                        <h2 class="text-2xl font-bold mb-6" style="color: #0f172a;">Send us a Message</h2>
                        <form action="{{ route('contact.store') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="space-y-5">
                                <div>
                                    <label for="name" class="block text-sm font-medium mb-2" style="color: #0f172a;">Name *</label>
                                    <input type="text" id="name" name="name" required
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm"
                                           value="{{ old('name') }}">
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium mb-2" style="color: #0f172a;">Email *</label>
                                    <input type="email" id="email" name="email" required
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm"
                                           value="{{ old('email') }}">
                                    @error('email')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="company" class="block text-sm font-medium mb-2" style="color: #0f172a;">Company</label>
                                    <input type="text" id="company" name="company"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm"
                                           value="{{ old('company') }}">
                                    @error('company')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-medium mb-2" style="color: #0f172a;">Message *</label>
                                    <textarea id="message" name="message" rows="5" required
                                              class="w-full px-4 py-2.5 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <button type="submit" 
                                            :disabled="submitting"
                                            class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700 transition-colors text-sm"
                                            :class="{ 'opacity-50 cursor-not-allowed': submitting }">
                                        <span x-show="!submitting">Send Message</span>
                                        <span x-show="submitting">Sending...</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4" style="color: #0f172a;">Visit Our Office</h2>
                <p class="text-lg" style="color: #64748b;">We're located in the heart of the financial district</p>
            </div>
            <div class="max-w-6xl mx-auto">
                <div class="bg-gray-100 rounded-lg overflow-hidden shadow-lg" style="height: 450px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.835434509041!2d-122.41941548468147!3d37.774929279759!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c6c8f4459%3A0xb10ed6d9b5050fa5!2s123%20Payment%20St%2C%20San%20Francisco%2C%20CA%2094105%2C%20USA!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-full">
                    </iframe>
                </div>
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                    <div>
                        <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="font-semibold mb-1" style="color: #0f172a;">Address</h3>
                        <p class="text-sm" style="color: #64748b;">123 Payment Street<br>San Francisco, CA 94105<br>United States</p>
                    </div>
                    <div>
                        <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <h3 class="font-semibold mb-1" style="color: #0f172a;">Phone</h3>
                        <p class="text-sm" style="color: #64748b;">+1 (555) 123-4567<br><span class="text-xs">Mon-Fri 9am-6pm EST</span></p>
                    </div>
                    <div>
                        <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="font-semibold mb-1" style="color: #0f172a;">Email</h3>
                        <p class="text-sm" style="color: #64748b;">hello@propay.com<br>support@propay.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
