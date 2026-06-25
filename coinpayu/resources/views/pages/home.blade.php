@extends('layouts.app')

@section('title', 'Home - Earn Daily Trading Platform')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-50 to-indigo-100 py-20 px-4 md:py-32">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div>
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-chart-line mr-2"></i>Professional Trading Platform
                </span>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                    Earn Daily With <span class="text-blue-600">Earn4You</span>
                </h1>
                <p class="text-lg text-gray-700 mb-8">
                    We combine expert traders and AI tools on Binance-style live sessions. Deposit a VIP plan, close your daily trades, grow your team, and withdraw profits — all from one dashboard.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('login') }}" class="px-8 py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition text-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 transition text-center">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </a>
                </div>
            </div>

            <!-- Right Image Placeholder -->
            <div class="hidden md:flex justify-center items-center">
                <div class="w-full h-80 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-3xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-8xl opacity-30"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Two Core Trading Engines -->
<section class="py-20 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Two Core Trading Engines</h2>
        <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">
            Every plan is powered by live experts and smart automation working together.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Card 1: Expert Team -->
            <div class="bg-white border-2 border-blue-100 rounded-2xl p-8 hover:shadow-xl transition">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-users text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">Expert Team</h3>
                <p class="text-gray-600">
                    Senior traders run live Binance sessions on your plan in the mornings to optimize your entry and exit points.
                </p>
            </div>

            <!-- Card 2: AI Bot Trading -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-purple-200 rounded-2xl p-8 hover:shadow-xl transition">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-robot text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">AI Bot Trading</h3>
                <p class="text-gray-600">
                    Automated bots scan markets 24/7 and execute algorithmic trades around the clock and execute the expert plan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- All Ways You Earn -->
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">All Ways You Earn</h2>
        <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">
            Earn on multiple streams including referral income — just one tool.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $earningMethods = [
                    ['icon' => 'fa-chart-line', 'title' => 'Expert Team Trading', 'desc' => 'Senior traders run live Binance sessions on your plan in the mornings.', 'color' => 'blue'],
                    ['icon' => 'fa-robot', 'title' => 'AI Bot Trading', 'desc' => 'Automated bots scan markets 24/7 and execute the expert plan.', 'color' => 'purple'],
                    ['icon' => 'fa-calendar', 'title' => 'Daily Live Trades', 'desc' => 'One trade per session picks daily and closes that and closes that same day.', 'color' => 'green'],
                    ['icon' => 'fa-users-cog', 'title' => 'Team Commission', 'desc' => 'Build your team and earn multi-level commission when members.', 'color' => 'blue'],
                    ['icon' => 'fa-wallet', 'title' => 'Salary Program', 'desc' => 'Earn recurring salary directly to your activity gains.', 'color' => 'purple'],
                    ['icon' => 'fa-money-bill-wave', 'title' => 'Fast Withdrawals', 'desc' => 'Withdraw your earnings instantly when you want it.', 'color' => 'red'],
                    ['icon' => 'fa-gift', 'title' => 'Daily Bonus', 'desc' => 'Check in every day and collect daily rewards bonuses.', 'color' => 'orange'],
                    ['icon' => 'fa-star', 'title' => 'Bonus Check-In', 'desc' => 'Complete special bonus objectives for extra bonus incentives.', 'color' => 'yellow'],
                ];
            @endphp

            @foreach($earningMethods as $method)
                @php
                    $colorMap = [
                        'blue' => 'bg-blue-100 text-blue-600',
                        'purple' => 'bg-purple-100 text-purple-600',
                        'green' => 'bg-green-100 text-green-600',
                        'red' => 'bg-red-100 text-red-600',
                        'orange' => 'bg-orange-100 text-orange-600',
                        'yellow' => 'bg-yellow-100 text-yellow-600',
                    ];
                @endphp
                <div class="bg-white rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 {{ $colorMap[$method['color']] }} rounded-lg flex items-center justify-center mb-4">
                        <i class="fas {{ $method['icon'] }} text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">{{ $method['title'] }}</h3>
                    <p class="text-gray-600 text-sm">{{ $method['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-16">How It Works</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $steps = [
                    ['number' => '01', 'title' => 'Register & Deposit', 'desc' => 'Join your account and choose a VIP plan that fits your budget.'],
                    ['number' => '02', 'title' => 'Plan Activated', 'desc' => 'Your deposit sparks your plan not start — trading starts immediately.'],
                    ['number' => '03', 'title' => 'Close Daily Trade', 'desc' => 'Watch your plan as you close the session and close profits.'],
                    ['number' => '04', 'title' => 'Graco & Withdraw', 'desc' => 'Grow your earnings, withdraw profits anytime anywhere.'],
                ];
            @endphp

            @foreach($steps as $step)
                <div class="text-center">
                    <div class="text-5xl font-bold text-blue-600 mb-4">{{ $step['number'] }}</div>
                    <h3 class="text-xl font-bold mb-3">{{ $step['title'] }}</h3>
                    <p class="text-gray-600">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- VIP Investment Plans -->
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">VIP Investment Plans</h2>
        <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">
            Pick a plan that fits your needs, then start earning today.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $plans = [
                    ['name' => 'VIP 1', 'price' => 200, 'deposit' => 'PKR 29K', 'bonus' => '$50', 'features' => ['Expert Trading', '24/7 Bots'], 'earning' => 'PKR 1,000'],
                    ['name' => 'VIP 2', 'price' => 500, 'deposit' => 'PKR 75K', 'bonus' => '$100', 'features' => ['Expert Trading', '24/7 Bots', 'Daily Bonus'], 'earning' => 'PKR 2,500'],
                    ['name' => 'VIP 3', 'price' => 1000, 'deposit' => 'PKR 1.5L', 'bonus' => '$200', 'features' => ['Expert Trading', '24/7 Bots', 'Daily Bonus', 'Priority Support'], 'earning' => 'PKR 5,000'],
                    ['name' => 'VIP 4', 'price' => 2000, 'deposit' => 'PKR 3L', 'bonus' => '$500', 'features' => ['Expert Trading', '24/7 Bots', 'Daily Bonus', 'Priority Support', 'Team Bonus'], 'earning' => 'PKR 10,000'],
                    ['name' => 'VIP 5', 'price' => 5000, 'deposit' => 'PKR 7.5L', 'bonus' => '$1000', 'features' => ['All Features', 'VIP Support', 'Weekly Bonus'], 'earning' => 'PKR 25,000'],
                    ['name' => 'VIP 6', 'price' => 10000, 'deposit' => 'PKR 15L', 'bonus' => '$2000', 'features' => ['All Features', 'Dedicated Manager', 'Monthly Bonus'], 'earning' => 'PKR 50,000'],
                ];
            @endphp

            @foreach($plans as $plan)
                <div class="bg-white rounded-2xl p-6 border-2 border-gray-100 hover:border-blue-500 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-2xl font-bold text-blue-600">{{ $plan['name'] }}</h3>
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                    </div>

                    <div class="mb-6">
                        <p class="text-sm text-gray-600">Deposit Required</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $plan['deposit'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">${{ $plan['price'] }}</p>
                    </div>

                    <div class="mb-6 pb-6 border-b-2 border-gray-100">
                        <p class="text-sm text-gray-600 mb-2">Welcome Bonus</p>
                        <p class="text-xl font-bold text-green-600">{{ $plan['bonus'] }}</p>
                    </div>

                    <div class="mb-6">
                        <p class="text-sm text-gray-600 mb-3">Daily Earnings Average</p>
                        <p class="text-lg font-bold text-gray-900">{{ $plan['earning'] }}</p>
                    </div>

                    <div class="mb-8">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Plan Includes:</p>
                        <ul class="space-y-2">
                            @foreach($plan['features'] as $feature)
                                <li class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-check text-green-600 mr-3"></i>{{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ route('register') }}" class="w-full py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition text-center block">
                        <i class="fas fa-arrow-right mr-2"></i>Register & Invest
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 px-4 bg-gradient-to-r from-blue-600 to-indigo-600">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Start Earning?</h2>
        <p class="text-lg text-blue-100 mb-8">Join thousands of traders making passive income daily.</p>
        <a href="{{ route('register') }}" class="px-10 py-4 bg-white text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition inline-block">
            Get Started Now
        </a>
    </div>
</section>

@endsection
