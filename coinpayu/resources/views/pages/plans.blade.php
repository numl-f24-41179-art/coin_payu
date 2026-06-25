@extends('layouts.app')

@section('title', 'Investment Plans - Choose Your VIP Plan')

@section('content')

<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-600 py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">VIP Investment Plans</h1>
        <p class="text-xl text-blue-100">Choose a plan that fits your budget and start earning today</p>
    </div>
</section>

<!-- Plans Grid -->
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $allPlans = [
                    [
                        'name' => 'VIP 1',
                        'badge' => 'Starter',
                        'price' => 200,
                        'deposit' => 'PKR 29,000',
                        'bonus' => '$50',
                        'daily' => 'PKR 1,000',
                        'monthly' => 'PKR 30,000',
                        'features' => [
                            'Expert Team Trading',
                            '24/7 AI Bot Trading',
                            'Daily Updates',
                            'Basic Support',
                            'Mobile App Access',
                        ]
                    ],
                    [
                        'name' => 'VIP 2',
                        'badge' => 'Popular',
                        'price' => 500,
                        'deposit' => 'PKR 75,000',
                        'bonus' => '$100',
                        'daily' => 'PKR 2,500',
                        'monthly' => 'PKR 75,000',
                        'featured' => true,
                        'features' => [
                            'Everything in VIP 1',
                            'Daily Bonus Program',
                            'Priority Support',
                            'Weekly Reports',
                            'Team Commissions (5%)',
                        ]
                    ],
                    [
                        'name' => 'VIP 3',
                        'badge' => 'Pro',
                        'price' => 1000,
                        'deposit' => 'PKR 1,50,000',
                        'bonus' => '$200',
                        'daily' => 'PKR 5,000',
                        'monthly' => 'PKR 1,50,000',
                        'features' => [
                            'Everything in VIP 2',
                            'Dedicated Account Manager',
                            'Priority Support 24/7',
                            'Monthly Bonus',
                            'Team Commissions (7%)',
                        ]
                    ],
                    [
                        'name' => 'VIP 4',
                        'badge' => 'Premium',
                        'price' => 2000,
                        'deposit' => 'PKR 3,00,000',
                        'bonus' => '$500',
                        'daily' => 'PKR 10,000',
                        'monthly' => 'PKR 3,00,000',
                        'features' => [
                            'Everything in VIP 3',
                            'Advanced Analytics',
                            'Custom Trading Strategy',
                            'Special Bonus Events',
                            'Team Commissions (10%)',
                        ]
                    ],
                    [
                        'name' => 'VIP 5',
                        'badge' => 'Elite',
                        'price' => 5000,
                        'deposit' => 'PKR 7,50,000',
                        'bonus' => '$1,000',
                        'daily' => 'PKR 25,000',
                        'monthly' => 'PKR 7,50,000',
                        'features' => [
                            'Everything in VIP 4',
                            'VIP Lounge Access',
                            'Private Support Line',
                            'Quarterly Bonus',
                            'Team Commissions (12%)',
                        ]
                    ],
                    [
                        'name' => 'VIP 6',
                        'badge' => 'Platinum',
                        'price' => 10000,
                        'deposit' => 'PKR 15,00,000',
                        'bonus' => '$2,000',
                        'daily' => 'PKR 50,000',
                        'monthly' => 'PKR 15,00,000',
                        'features' => [
                            'Everything in VIP 5',
                            'Lifetime Premium Status',
                            'Personal Account Manager',
                            'Exclusive Events',
                            'Team Commissions (15%)',
                        ]
                    ],
                ];
            @endphp

            @foreach($allPlans as $plan)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition {{ isset($plan['featured']) ? 'md:scale-105 border-4 border-blue-500' : 'border-2 border-gray-200' }}">
                    @if(isset($plan['featured']))
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-2 px-4 text-center">
                            <span class="font-bold text-sm">⭐ MOST POPULAR ⭐</span>
                        </div>
                    @endif

                    <div class="p-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-3xl font-bold text-gray-900">{{ $plan['name'] }}</h3>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">{{ $plan['badge'] }}</span>
                        </div>

                        <div class="mb-8">
                            <p class="text-gray-600 text-sm mb-2">Initial Investment</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $plan['deposit'] }}</p>
                            <p class="text-gray-500 text-xs mt-1">${{ $plan['price'] }} USD</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-8 pb-8 border-b-2 border-gray-100">
                            <div>
                                <p class="text-gray-600 text-sm">Welcome Bonus</p>
                                <p class="text-2xl font-bold text-green-600">{{ $plan['bonus'] }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Daily Earnings</p>
                                <p class="text-2xl font-bold text-blue-600">{{ $plan['daily'] }}</p>
                            </div>
                        </div>

                        <div class="mb-8">
                            <p class="text-gray-600 text-sm mb-2">Monthly Average</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $plan['monthly'] }}</p>
                        </div>

                        <div class="mb-8">
                            <p class="text-sm font-semibold text-gray-700 mb-4">Plan Includes:</p>
                            <ul class="space-y-3">
                                @foreach($plan['features'] as $feature)
                                    <li class="flex items-start">
                                        <i class="fas fa-star text-yellow-400 mr-3 mt-1 text-xs"></i>
                                        <span class="text-sm text-gray-600">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="space-y-3">
                            <a href="{{ route('register') }}" class="w-full py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition text-center block">
                                <i class="fas fa-arrow-right mr-2"></i>Select Plan
                            </a>
                            <button class="w-full py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition comparison-btn" data-plan="{{ $plan['name'] }}">
                                Compare
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section class="py-20 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16">Plan Comparison</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-6 py-4 font-bold">Features</th>
                        <th class="px-6 py-4 font-bold text-center">VIP 1</th>
                        <th class="px-6 py-4 font-bold text-center">VIP 2</th>
                        <th class="px-6 py-4 font-bold text-center">VIP 3</th>
                        <th class="px-6 py-4 font-bold text-center">VIP 4</th>
                        <th class="px-6 py-4 font-bold text-center">VIP 5</th>
                        <th class="px-6 py-4 font-bold text-center">VIP 6</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b-2 border-gray-200 hover:bg-blue-50">
                        <td class="px-6 py-4 font-semibold">Expert Trading</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                    </tr>
                    <tr class="border-b-2 border-gray-200 hover:bg-blue-50">
                        <td class="px-6 py-4 font-semibold">24/7 AI Bots</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                    </tr>
                    <tr class="border-b-2 border-gray-200 hover:bg-blue-50">
                        <td class="px-6 py-4 font-semibold">Daily Bonus</td>
                        <td class="px-6 py-4 text-center">-</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                    </tr>
                    <tr class="border-b-2 border-gray-200 hover:bg-blue-50">
                        <td class="px-6 py-4 font-semibold">Dedicated Manager</td>
                        <td class="px-6 py-4 text-center">-</td>
                        <td class="px-6 py-4 text-center">-</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-600"></i></td>
                    </tr>
                    <tr class="border-b-2 border-gray-200 hover:bg-blue-50">
                        <td class="px-6 py-4 font-semibold">Team Commissions</td>
                        <td class="px-6 py-4 text-center">3%</td>
                        <td class="px-6 py-4 text-center">5%</td>
                        <td class="px-6 py-4 text-center">7%</td>
                        <td class="px-6 py-4 text-center">10%</td>
                        <td class="px-6 py-4 text-center">12%</td>
                        <td class="px-6 py-4 text-center">15%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
