<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold text-blue-600">Earn4You</span>
            </div>

            <!-- Desktop Menu -->
            <div id="nav-menu" class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Home
                </a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                    How It Works
                </a>
                <a href="{{ route('plans') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Plans
                </a>
                <a href="{{ route('faq') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                    FAQ
                </a>
            </div>

            <!-- Auth Buttons -->
            <div class="hidden md:flex space-x-4">
                @if(Auth::check())
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-6 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Register
                    </a>
                @endif
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-700">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="nav-menu" class="hidden md:hidden pb-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded">Home</a>
            <a href="{{ route('about') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded">How It Works</a>
            <a href="{{ route('plans') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded">Plans</a>
            <a href="{{ route('faq') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded">FAQ</a>
            <hr class="my-2">
            @if(Auth::check())
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-blue-600 font-medium">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 font-medium">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block px-4 py-2 text-blue-600 font-medium">Login</a>
                <a href="{{ route('register') }}" class="block px-4 py-2 text-blue-600 font-medium">Register</a>
            @endif
        </div>
    </div>
</nav>
