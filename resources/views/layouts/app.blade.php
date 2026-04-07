<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary Meta Tags -->
    <title>{{ $title ?? 'ProPay - Modern Payment Solutions' }}</title>
    <meta name="title" content="{{ $title ?? 'ProPay - Modern Payment Solutions' }}">
    <meta name="description" content="{{ $description ?? 'ProPay offers secure, fast, and reliable payment solutions for businesses of all sizes.' }}">
    <meta name="keywords" content="{{ $keywords ?? 'payment gateway, payment processing, online payments, fintech, ProPay, secure payments, payment API, merchant services, e-commerce payments' }}">
    <meta name="author" content="ProPay">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    <meta name="theme-color" content="#2563eb">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Sitemap -->
    <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'ProPay - Modern Payment Solutions' }}">
    <meta property="og:description" content="{{ $description ?? 'ProPay offers secure, fast, and reliable payment solutions for businesses of all sizes.' }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:site_name" content="ProPay">
    <meta property="og:locale" content="en_US">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $title ?? 'ProPay - Modern Payment Solutions' }}">
    <meta name="twitter:description" content="{{ $description ?? 'ProPay offers secure, fast, and reliable payment solutions for businesses of all sizes.' }}">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">
    <meta name="twitter:creator" content="@propay">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "ProPay",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo.png') }}",
        "description": "ProPay offers secure, fast, and reliable payment solutions for businesses of all sizes.",
        "sameAs": [
            "https://www.linkedin.com/company/propay",
            "https://www.facebook.com/propay",
            "https://www.instagram.com/propay",
            "https://www.youtube.com/@propay",
            "https://www.tiktok.com/@propay"
        ],
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Service",
            "url": "{{ route('contact') }}"
        }
    }
    </script>
    @if(request()->routeIs('home'))
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "ProPay",
        "url": "{{ url('/') }}",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ url('/search?q={search_term_string}') }}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    @endif
    @if(request()->routeIs('pricing'))
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Service",
        "serviceType": "Payment Processing",
        "provider": {
            "@type": "Organization",
            "name": "ProPay"
        },
        "areaServed": "Worldwide",
        "description": "Secure payment processing solutions for businesses"
    }
    </script>
    @endif
    @if(request()->routeIs('faq'))
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "What payment methods does ProPay support?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "ProPay supports a wide range of payment methods including credit cards (Visa, Mastercard, American Express), debit cards, digital wallets (Apple Pay, Google Pay, PayPal), bank transfers, and more. We support payments from over 50 countries worldwide."
                }
            },
            {
                "@type": "Question",
                "name": "How secure is ProPay?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "ProPay is PCI DSS Level 1 certified, the highest level of security certification in the payment industry. We use 256-bit SSL encryption for all data transmission and store sensitive information using industry-standard encryption methods."
                }
            },
            {
                "@type": "Question",
                "name": "How long does it take to set up ProPay?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Setting up ProPay is quick and easy. Most businesses can get started within 24-48 hours after account approval. Our API integration typically takes 1-2 days for developers."
                }
            }
        ]
    }
    </script>
    @endif
    <!-- Breadcrumb Schema -->
    @if(!request()->routeIs('home'))
    @php
        $breadcrumbs = [
            ['position' => 1, 'name' => 'Home', 'url' => url('/')]
        ];
        
        if(request()->routeIs('about')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'About', 'url' => route('about')];
        } elseif(request()->routeIs('features')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'Features', 'url' => route('features')];
        } elseif(request()->routeIs('pricing')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'Pricing', 'url' => route('pricing')];
        } elseif(request()->routeIs('faq')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'FAQ', 'url' => route('faq')];
        } elseif(request()->routeIs('contact')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'Contact', 'url' => route('contact')];
        } elseif(request()->routeIs('terms')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'Terms and Conditions', 'url' => route('terms')];
        } elseif(request()->routeIs('privacy')) {
            $breadcrumbs[] = ['position' => 2, 'name' => 'Privacy Policy', 'url' => route('privacy')];
        }
    @endphp
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            @foreach($breadcrumbs as $index => $breadcrumb)
            {
                "@type": "ListItem",
                "position": {{ $breadcrumb['position'] }},
                "name": "{{ $breadcrumb['name'] }}",
                "item": "{{ $breadcrumb['url'] }}"
            }@if($index < count($breadcrumbs) - 1),@endif
            @endforeach
        ]
    }
    </script>
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|poppins:300,400,500,600,700,800,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white">
    @include('components.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('components.footer')

    @if(session('success'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 5000)"
             class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif
</body>
</html>

