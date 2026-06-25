<footer class="bg-gray-900 text-gray-300 pt-16 pb-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <!-- About Column -->
            <div>
                <div class="flex items-center space-x-2 mb-6">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                    <span class="text-2xl font-bold text-white">Earn4You</span>
                </div>
                <p class="text-sm text-gray-400 mb-6">
                    A professional trading platform combining expert traders and AI automation for daily earnings.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Platform Links -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Platform</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition">How It Works</a></li>
                    <li><a href="{{ route('plans') }}" class="hover:text-blue-400 transition">Investment Plans</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-blue-400 transition">FAQ</a></li>
                </ul>
            </div>

            <!-- Account Links -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Account</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-blue-400 transition">Register</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Forgot Password</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Support</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Contact</h3>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <i class="fas fa-envelope text-blue-400 mr-3 mt-1"></i>
                        <span>support@earn4you.com</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-phone text-blue-400 mr-3 mt-1"></i>
                        <span>+92 (300) 123-4567</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt text-blue-400 mr-3 mt-1"></i>
                        <span>Islamabad, Pakistan</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <hr class="border-gray-700 my-8">

        <!-- Bottom Footer -->
        <div class="flex flex-col md:flex-row justify-between items-center">
            <p class="text-sm text-gray-400 mb-4 md:mb-0">
                &copy; 2024 Earn4You. All rights reserved.
            </p>
            <div class="flex space-x-6">
                <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition">Privacy Policy</a>
                <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition">Terms of Service</a>
                <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
