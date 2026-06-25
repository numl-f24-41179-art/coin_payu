@extends('layouts.app')

@section('title', 'How It Works - Step by Step Guide')

@section('content')

<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-600 py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">How It Works</h1>
        <p class="text-xl text-blue-100">Four simple steps to start earning daily</p>
    </div>
</section>

<!-- Step-by-Step Guide -->
<section class="py-20 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="space-y-16">
            <!-- Step 1 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="text-6xl font-bold text-blue-600 mb-6">01</div>
                    <h2 class="text-4xl font-bold mb-4">Register & Choose Your Plan</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Create your account in minutes and choose a VIP plan that matches your investment budget. Each plan offers different earning potential and benefits.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Quick and easy registration process</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>6 VIP plans to choose from</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Welcome bonus on first deposit</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-blue-100 rounded-3xl h-80 flex items-center justify-center">
                    <i class="fas fa-user-plus text-6xl text-blue-600 opacity-30"></i>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="bg-indigo-100 rounded-3xl h-80 flex items-center justify-center order-2 md:order-1">
                    <i class="fas fa-money-bill-wave text-6xl text-indigo-600 opacity-30"></i>
                </div>
                <div class="order-1 md:order-2">
                    <div class="text-6xl font-bold text-indigo-600 mb-6">02</div>
                    <h2 class="text-4xl font-bold mb-4">Make Your Deposit</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Deposit the required amount for your chosen VIP plan. We accept multiple payment methods for your convenience and process deposits instantly.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Multiple payment options</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Instant deposit processing</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Secure payment gateway</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="text-6xl font-bold text-green-600 mb-6">03</div>
                    <h2 class="text-4xl font-bold mb-4">Activate Your Trading Plan</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Once your deposit is confirmed, your trading plan is instantly activated. Our expert traders and AI bots immediately begin working on your investment.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Plan activates instantly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>24/7 automated trading</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Real-time dashboard updates</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-green-100 rounded-3xl h-80 flex items-center justify-center">
                    <i class="fas fa-rocket text-6xl text-green-600 opacity-30"></i>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="bg-purple-100 rounded-3xl h-80 flex items-center justify-center order-2 md:order-1">
                    <i class="fas fa-chart-line text-6xl text-purple-600 opacity-30"></i>
                </div>
                <div class="order-1 md:order-2">
                    <div class="text-6xl font-bold text-purple-600 mb-6">04</div>
                    <h2 class="text-4xl font-bold mb-4">Earn & Withdraw Daily</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Watch your earnings grow daily! Check your dashboard anytime to see your profits. Withdraw your earnings anytime with no hidden fees.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Daily earnings credited</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Withdraw anytime</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Fast & secure withdrawals</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Features -->
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16">Why Choose Earn4You?</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $features = [
                    ['icon' => 'fa-users', 'title' => 'Expert Team', 'desc' => 'Professional traders with years of experience managing trading operations.'],
                    ['icon' => 'fa-robot', 'title' => 'Advanced AI', 'desc' => 'Cutting-edge automation that trades 24/7 without human intervention.'],
                    ['icon' => 'fa-shield-alt', 'title' => 'Secure', 'desc' => 'Bank-level security to protect your funds and personal information.'],
                    ['icon' => 'fa-lightning-bolt', 'title' => 'Fast Withdrawals', 'desc' => 'Get your earnings within hours, not days.'],
                    ['icon' => 'fa-chart-line', 'title' => 'Transparent', 'desc' => 'Real-time dashboard showing all your trading activity and earnings.'],
                    ['icon' => 'fa-headset', 'title' => '24/7 Support', 'desc' => 'Customer support team always ready to help you.'],
                ];
            @endphp

            @foreach($features as $feature)
                <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas {{ $feature['icon'] }} text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">{{ $feature['title'] }}</h3>
                    <p class="text-gray-600">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 px-4 bg-gradient-to-r from-blue-600 to-indigo-600">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Get Started?</h2>
        <p class="text-lg text-blue-100 mb-8">Join thousands of members earning daily passive income.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition inline-block">
                Register Now
            </a>
            <a href="{{ route('contact') }}" class="px-8 py-4 border-2 border-white text-white rounded-lg font-bold hover:bg-white hover:text-blue-600 transition inline-block">
                Contact Us
            </a>
        </div>
    </div>
</section>

@endsection
