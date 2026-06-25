@extends('layouts.app')

@section('title', 'FAQ - Frequently Asked Questions')

@section('content')

<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-600 py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Frequently Asked Questions</h1>
        <p class="text-xl text-blue-100">Find answers to common questions about our platform</p>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <div class="space-y-6">
            @php
                $faqs = [
                    [
                        'question' => 'What is Earn4You?',
                        'answer' => 'Earn4You is a professional trading platform that combines expert traders and AI bots to generate daily profits. You deposit a VIP plan, our team trades on Binance, and you earn daily returns.'
                    ],
                    [
                        'question' => 'How do I start?',
                        'answer' => 'Simply register, choose a VIP plan, deposit the required amount, and your trading plan will be activated immediately. Your earnings will start accumulating from the first trading session.'
                    ],
                    [
                        'question' => 'What is the minimum investment?',
                        'answer' => 'Our minimum VIP plan (VIP 1) requires a deposit of PKR 29,000 (approximately $200). You can choose any plan that suits your budget.'
                    ],
                    [
                        'question' => 'Can I withdraw my earnings anytime?',
                        'answer' => 'Yes! You can withdraw your earnings anytime through our fast withdrawal system. Simply go to your wallet and request a withdrawal.'
                    ],
                    [
                        'question' => 'How much can I earn daily?',
                        'answer' => 'Daily earnings depend on your VIP plan. For example, VIP 1 members earn approximately PKR 1,000 per day on average, while VIP 6 members can earn up to PKR 50,000 daily.'
                    ],
                    [
                        'question' => 'Is it safe to invest?',
                        'answer' => 'Earn4You uses professional traders and automated AI bots with risk management strategies. However, all trading carries some risk. We recommend starting with a plan you can afford to invest.'
                    ],
                    [
                        'question' => 'How does the referral program work?',
                        'answer' => 'Earn commissions when you refer friends and family. You earn multi-level commissions from your referrals and their referrals, creating a growing passive income stream.'
                    ],
                    [
                        'question' => 'What payment methods are accepted?',
                        'answer' => 'We accept multiple payment methods including bank transfers, credit/debit cards, cryptocurrency, and mobile payment platforms.'
                    ],
                    [
                        'question' => 'When do I receive my earnings?',
                        'answer' => 'Earnings are credited to your wallet daily after each trading session. You can view your earnings in real-time from your dashboard.'
                    ],
                    [
                        'question' => 'Can I upgrade my plan?',
                        'answer' => 'Yes! You can upgrade to a higher VIP plan anytime. Simply deposit the additional required amount and your plan will be upgraded instantly.'
                    ],
                ];
            @endphp

            @foreach($faqs as $index => $faq)
                <div class="bg-white rounded-xl border-2 border-gray-200 hover:border-blue-500 transition overflow-hidden">
                    <button class="faq-toggle w-full px-8 py-6 flex justify-between items-start hover:bg-blue-50 transition cursor-pointer" data-faq="{{ $index }}">
                        <h3 class="text-lg font-bold text-gray-900 text-left pr-4">{{ $faq['question'] }}</h3>
                        <i class="fas fa-chevron-down text-blue-600 flex-shrink-0 mt-1"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6 border-t-2 border-gray-100" data-faq="{{ $index }}">
                        <p class="text-gray-600 leading-relaxed">{{ $faq['answer'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Support -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-6">Still Have Questions?</h2>
        <p class="text-gray-600 mb-8">Can't find the answer you're looking for? Contact our support team.</p>
        <a href="{{ route('contact') }}" class="px-8 py-3 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition inline-block">
            Contact Support
        </a>
    </div>
</section>

<!-- FAQ Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggles = document.querySelectorAll('.faq-toggle');

        toggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const faqIndex = this.getAttribute('data-faq');
                const content = document.querySelector(`.faq-content[data-faq="${faqIndex}"]`);
                const icon = this.querySelector('i');

                content.classList.toggle('hidden');
                icon.classList.toggle('fa-chevron-down');
                icon.classList.toggle('fa-chevron-up');
            });
        });
    });
</script>

@endsection
