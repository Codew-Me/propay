<header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200">
    <nav class="container-custom" x-data="{ mobileMenuOpen: false }">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                <div class="w-8 h-8 bg-indigo-600 flex items-center justify-center">
                    <span class="text-white font-semibold text-sm">P</span>
                </div>
                <span class="text-lg font-semibold tracking-tight" style="color: #0f172a;">ProPay</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-6" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}" aria-label="Home page">Home</a>
                <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('about') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}" aria-label="About ProPay">About</a>
                <a href="{{ route('features') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('features') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}" aria-label="ProPay Features">Features</a>
                <a href="{{ route('pricing') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('pricing') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}" aria-label="Pricing Plans">Pricing</a>
                <a href="{{ route('faq') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('faq') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}" aria-label="Frequently Asked Questions">FAQ</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('contact') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}" aria-label="Contact ProPay">Contact</a>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-700 hover:text-gray-900' }}">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-3">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                            Logout
                        </button>
                    </form>
                @else
                    <div class="ml-6 flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                            Sign Up
                        </a>
                    </div>
                @endauth
            </nav>

            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="mobileMenuOpen" 
             x-cloak
             class="md:hidden pb-4 border-t border-gray-200"
             style="display: none;">
            <div class="flex flex-col space-y-1 pt-3">
                <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">Home</a>
                <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('about') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">About</a>
                <a href="{{ route('features') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('features') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">Features</a>
                <a href="{{ route('pricing') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('pricing') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">Pricing</a>
                <a href="{{ route('faq') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('faq') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">FAQ</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('contact') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">Contact</a>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 text-sm font-medium text-gray-700 text-left transition-colors hover:bg-gray-50">
                            Logout
                        </button>
                    </form>
                @else
                    <div class="pt-2 space-y-2">
                        <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="block px-3 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors text-center">
                            Sign Up
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</header>
