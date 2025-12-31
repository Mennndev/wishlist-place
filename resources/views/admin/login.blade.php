@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')

<div class="min-h-screen flex items-center justify-center px-4 py-12">

    <div class="max-w-md w-full">

        <!-- Card -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gradient-to-r from-pink-600 to-rose-600 px-8 py-10 text-center text-white">
                <div class="text-5xl mb-4">🔐</div>
                <h2 class="font-heading text-3xl font-bold">Admin Login</h2>
                <p class="text-pink-100 mt-2">Access your wishlist dashboard</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="px-8 py-10 space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus: ring-2 focus:ring-pink-500 focus:border-transparent transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password"
                           name="password"
                           id="password"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox"
                           name="remember"
                           id="remember"
                           class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                    <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-600 to-rose-600 text-white font-semibold py-3 rounded-xl hover:from-pink-700 hover:to-rose-700 transition transform hover:scale-105 shadow-lg">
                    Login to Dashboard 💕
                </button>

            </form>

            <!-- Footer -->
            <div class="px-8 py-6 bg-gray-50 text-center border-t">
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover: text-pink-600 transition">
                    ← Back to Home
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
