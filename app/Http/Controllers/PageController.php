<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page
     */
    public function home()
    {
        return view('pages.home', [
            'title' => 'ProPay - Modern Payment Solutions | Secure Payment Gateway',
            'description' => 'ProPay offers secure, fast, and reliable payment solutions for businesses of all sizes. Accept payments seamlessly with our advanced payment gateway. Start accepting online payments today.',
            'keywords' => 'payment gateway, payment processing, online payments, secure payments, payment API, merchant services, e-commerce payments, payment solutions, fintech, payment platform',
        ]);
    }

    /**
     * Display the about page
     */
    public function about()
    {
        return view('pages.about', [
            'title' => 'About ProPay - Our Mission & Vision | Payment Solutions Company',
            'description' => 'Learn about ProPay\'s mission to revolutionize payment processing with cutting-edge technology and exceptional security. Discover our commitment to providing the best payment solutions.',
            'keywords' => 'about ProPay, payment company, fintech company, payment solutions provider, payment technology, secure payment processing, payment innovation',
        ]);
    }

    /**
     * Display the features page
     */
    public function features()
    {
        return view('pages.features', [
            'title' => 'ProPay Features - Powerful Payment Solutions & Tools',
            'description' => 'Discover ProPay\'s comprehensive features including multiple payment methods, API integration, real-time analytics, fraud protection, recurring payments, and more. Everything you need for seamless payment processing.',
            'keywords' => 'payment features, payment methods, payment API, payment integration, payment analytics, fraud protection, recurring payments, multi-currency payments, payment dashboard',
        ]);
    }

    /**
     * Display the pricing page
     */
    public function pricing()
    {
        $packages = \App\Models\Package::where('is_active', true)->orderBy('sort_order')->get();
        $user = auth()->user();
        $activeSubscription = $user ? $user->activeSubscription : null;

        return view('pages.pricing', [
            'title' => 'ProPay Pricing - Transparent Payment Plans & Pricing',
            'description' => 'Choose the perfect ProPay plan for your business. Transparent pricing with no hidden fees. Compare our Basic, Standard, and Premium plans. Start with a plan that fits your needs.',
            'keywords' => 'payment pricing, payment plans, payment fees, payment costs, merchant pricing, payment gateway pricing, affordable payment solutions, payment rates',
            'packages' => $packages,
            'activeSubscription' => $activeSubscription,
        ]);
    }

    /**
     * Display the FAQ page
     */
    public function faq()
    {
        return view('pages.faq', [
            'title' => 'ProPay FAQ - Frequently Asked Questions About Payment Solutions',
            'description' => 'Find answers to common questions about ProPay payment solutions, integration, security, pricing, features, and more. Get help with your payment processing questions.',
            'keywords' => 'payment FAQ, payment questions, payment help, payment support, payment integration help, payment gateway FAQ, payment processing questions',
        ]);
    }

    /**
     * Display the contact page
     */
    public function contact()
    {
        return view('pages.contact', [
            'title' => 'Contact ProPay - Get in Touch | Request Demo',
            'description' => 'Get in touch with ProPay. Our team is ready to help you with your payment solution needs. Request a demo, ask questions, or get support. We\'re here to help.',
            'keywords' => 'contact ProPay, payment support, payment help, request demo, payment consultation, payment sales, payment customer service',
        ]);
    }

    /**
     * Display the terms and conditions page
     */
    public function terms()
    {
        return view('pages.terms', [
            'title' => 'Terms and Conditions - ProPay',
            'description' => 'Review ProPay\'s Terms & Conditions to understand the eligibility criteria, approval process, payment schedules, late fees, and policies related to our payment services.',
            'keywords' => 'terms and conditions, ProPay terms, payment terms, service agreement, user agreement, payment policies',
        ]);
    }

    /**
     * Display the privacy policy page
     */
    public function privacy()
    {
        return view('pages.privacy', [
            'title' => 'Privacy Policy - ProPay',
            'description' => 'Read ProPay\'s Privacy Policy to understand how we collect, manage, and use your personal information. Learn about our commitment to protecting your data privacy.',
            'keywords' => 'privacy policy, data protection, personal information, privacy rights, data security, GDPR compliance',
        ]);
    }

    /**
     * Display the API documentation page
     */
    public function apiDocs()
    {
        return view('pages.api-docs', [
            'title' => 'API Documentation - ProPay',
            'description' => 'Learn how to integrate ProPay payment gateway into your application. Complete API documentation with examples and code snippets.',
            'keywords' => 'ProPay API, payment API, API documentation, payment integration, webhook, payment gateway API',
        ]);
    }
}

