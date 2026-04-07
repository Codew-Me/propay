@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="container-custom text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4" style="color: #0f172a;" data-aos="fade-up">
                Simple, Transparent Pricing
            </h1>
            <p class="text-lg max-w-2xl mx-auto" style="color: #64748b;" data-aos="fade-up" data-aos-delay="100">
                Choose the perfect plan for your business. No hidden fees, no surprises.
            </p>
        </div>
    </section>

    <!-- Pricing Cards -->
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
                @foreach($packages as $index => $package)
                    @php
                        $isPopular = $package->slug === 'standard';
                        $isActive = $activeSubscription && $activeSubscription->package_id === $package->id;
                        $isPremium = $package->slug === 'premium';
                    @endphp
                    <div class="bg-white p-8 rounded-lg {{ $isPopular ? 'border-2 border-indigo-600' : 'border border-gray-200' }} hover:shadow-lg transition-shadow relative" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        @if($isPopular)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-xs font-semibold">Most Popular</span>
                            </div>
                        @endif
                        @if($isActive)
                            <div class="absolute top-4 right-4">
                                <span class="px-2 py-1 bg-green-50 text-green-700 text-xs font-medium rounded">Activated</span>
                            </div>
                        @endif
                        <div class="text-center">
                            <h3 class="text-xl font-semibold mb-2" style="color: #0f172a;">{{ $package->name }}</h3>
                            <p class="text-sm mb-6" style="color: #64748b;">{{ $package->description }}</p>
                            <div class="mb-6">
                                @if($isPremium)
                                    <span class="text-4xl font-bold" style="color: #0f172a;">Custom</span>
                                    <p class="text-xs mt-2" style="color: #94a3b8;">pricing</p>
                                @else
                                    <span class="text-4xl font-bold" style="color: #0f172a;">{{ number_format($package->transaction_fee_percentage, 1) }}%</span>
                                    @if($package->transaction_fee_fixed > 0)
                                        <span class="text-sm" style="color: #64748b;"> + ${{ number_format($package->transaction_fee_fixed, 2) }}</span>
                                    @endif
                                    <p class="text-xs mt-2" style="color: #94a3b8;">per transaction</p>
                                @endif
                            </div>
                            <ul class="text-left space-y-3 mb-8">
                                @foreach($package->features ?? [] as $feature)
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-indigo-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-sm" style="color: #64748b;">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            @auth
                                @if($isActive)
                                    <button disabled class="block w-full px-6 py-3 border-2 border-gray-300 text-gray-400 font-semibold rounded-lg cursor-not-allowed text-center">
                                        Already Activated
                                    </button>
                                @elseif($isPremium)
                                    <a href="{{ route('contact') }}" class="block w-full px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-gray-400 transition-colors text-center">
                                        Request Demo
                                    </a>
                                @else
                                    <form action="{{ route('packages.purchase', $package->slug) }}" method="POST" class="inline-block w-full">
                                        @csrf
                                        <button type="submit" class="w-full px-6 py-3 {{ $isPopular ? 'bg-indigo-600 text-white hover:bg-indigo-700' : 'border-2 border-gray-300 text-gray-700 hover:border-gray-400' }} font-semibold rounded-lg transition-colors">
                                            {{ $isPopular ? 'Purchase Now' : 'Purchase' }}
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('register') }}" class="block w-full px-6 py-3 {{ $isPopular ? 'bg-indigo-600 text-white hover:bg-indigo-700' : 'border-2 border-gray-300 text-gray-700 hover:border-gray-400' }} font-semibold rounded-lg transition-colors text-center">
                                    {{ $isPremium ? 'Request Demo' : 'Sign Up' }}
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Feature Comparison -->
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold mb-4" style="color: #0f172a;">Compare Plans</h2>
                <p class="text-lg" style="color: #64748b;">See what's included in each plan</p>
            </div>
            <div class="max-w-4xl mx-auto overflow-x-auto">
                <table class="w-full bg-white rounded-lg border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold" style="color: #0f172a;">Feature</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold" style="color: #0f172a;">Basic</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold" style="color: #0f172a;">Standard</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold" style="color: #0f172a;">Premium</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Monthly Transaction Limit</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">$10K</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">$100K</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Unlimited</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Payment Methods</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Standard</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">All</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">All</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Support</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Email</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Priority</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">24/7 Phone</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Analytics</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Basic</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Advanced</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">Advanced</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Recurring Payments</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">-</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">✓</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">✓</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Multi-Currency</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">-</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">✓</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">✓</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm" style="color: #64748b;">Account Manager</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">-</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">-</td>
                            <td class="px-6 py-4 text-center text-sm" style="color: #0f172a;">✓</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-indigo-600">
        <div class="container-custom text-center">
            <div data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Questions About Pricing?</h2>
                <p class="text-lg text-indigo-100 mb-8 max-w-2xl mx-auto">Our team is here to help you choose the right plan for your business.</p>
                <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                    Request Demo
                </a>
            </div>
        </div>
    </section>
@endsection
