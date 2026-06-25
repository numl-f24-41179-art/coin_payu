@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-indigo-600">Create Account</h2>
            <p class="text-gray-500 mt-2">Join Earn4You today</p>
        </div>

        <form action="#" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    Full Name
                </label>
                <input
                    type="text"
                    name="name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Enter your full name"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    Email Address
                </label>
                <input
                    type="email"
                    name="email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Create a password"
                    required
                >
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    Confirm Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Confirm password"
                    required
                >
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition"
            >
                Create Account
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="text-indigo-600 font-semibold">
                    Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
