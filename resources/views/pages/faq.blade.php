@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-white via-indigo-50/30 to-white">
        <div class="container-custom text-center">
            <div class="inline-block mb-6">
                <span class="px-4 py-1.5 bg-indigo-100 text-indigo-700 text-xs font-semibold rounded-full uppercase tracking-wide">Support</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6" style="color: #0f172a;">
                Frequently Asked Questions
            </h1>
            <p class="text-xl max-w-3xl mx-auto leading-relaxed" style="color: #475569;">
                Find comprehensive answers to common questions about ProPay's payment solutions, integration, security, and business features.
            </p>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="container-custom max-w-5xl">
            <div class="space-y-4" x-data="{ activeId: null }">
                <!-- FAQ Item 1 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 1 ? null : 1" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">What payment methods does ProPay support?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 1 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 1" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>ProPay supports a wide range of payment methods including credit cards (Visa, Mastercard, American Express), debit cards, digital wallets (Apple Pay, Google Pay, PayPal), bank transfers, and more. We support payments from over 50 countries worldwide.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 2 ? null : 2" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">How secure is ProPay?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 2 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 2" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>ProPay is PCI DSS Level 1 certified, the highest level of security certification in the payment industry. We use 256-bit SSL encryption for all data transmission and store sensitive information using industry-standard encryption methods. Your data security is our top priority.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 3 ? null : 3" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">How long does it take to set up ProPay?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 3 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 3" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>Setting up ProPay is quick and easy. You can create an account in minutes and start accepting payments within 24-48 hours after account verification. Our API integration typically takes 1-2 hours for developers, and we provide comprehensive documentation and support to help you get started.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 4 ? null : 4" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">What are the transaction fees?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 4 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 4" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>Our pricing is transparent with no hidden fees. Basic plan charges 2.9% + $0.30 per transaction, Standard plan charges 2.5% + $0.30 per transaction, and Premium plans have custom pricing based on volume. There are no setup fees, monthly fees (for Basic and Standard), or cancellation fees.</p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 5 ? null : 5" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">How do I integrate ProPay into my website?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 5 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 5" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>ProPay offers multiple integration options: RESTful API for custom integrations, pre-built plugins for popular platforms (WooCommerce, Shopify, Magento), and hosted payment pages. Our comprehensive documentation includes code examples, SDKs for popular languages, and step-by-step guides. Our support team is also available to assist with integration.</p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 6 ? null : 6" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">What currencies does ProPay support?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 6 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 6" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>ProPay supports over 50 currencies including USD, EUR, GBP, CAD, AUD, JPY, and many more. You can accept payments in multiple currencies and automatically convert them to your settlement currency. Multi-currency support is available on Standard and Premium plans.</p>
                    </div>
                </div>

                <!-- FAQ Item 7 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 7 ? null : 7" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">How quickly are funds transferred to my account?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 7 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 7" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>Funds are typically transferred to your bank account within 2-3 business days after a transaction is processed. For Premium plan customers, we offer next-day transfers. You can view all pending and completed transfers in your ProPay dashboard.</p>
                    </div>
                </div>

                <!-- FAQ Item 8 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 8 ? null : 8" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">What kind of support do you offer?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 8 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 8" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>We offer comprehensive support across all plans. Basic plan includes email support, Standard plan includes priority email and chat support, and Premium plan includes 24/7 phone support with a dedicated account manager. All plans include access to our knowledge base and documentation.</p>
                    </div>
                </div>

                <!-- FAQ Item 9 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 9 ? null : 9" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">Can I process recurring payments or subscriptions?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 9 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 9" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>Yes! Recurring payments and subscription billing are available on Standard and Premium plans. You can set up flexible billing cycles, trial periods, proration, and manage subscriptions through our dashboard or API. This feature is perfect for SaaS businesses, membership sites, and subscription services.</p>
                    </div>
                </div>

                <!-- FAQ Item 10 -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-xl p-8 hover:shadow-lg transition-all">
                    <button @click="activeId = activeId === 10 ? null : 10" class="w-full flex items-center justify-between text-left">
                        <h3 class="text-lg font-semibold" style="color: #0f172a;">Is there a minimum transaction amount?</h3>
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeId === 10 }" style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="activeId === 10" x-collapse class="mt-4 text-sm" style="color: #64748b;">
                        <p>There is no minimum transaction amount with ProPay. You can process payments of any size, from micro-transactions to large enterprise payments. Our flexible pricing structure ensures you only pay for what you use.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
