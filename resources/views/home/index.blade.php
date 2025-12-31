@extends('layouts.app')

@section('title', 'Places We\'ll Go Together 💕')

@section('content')

<!-- Hero Section -->
<header class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pink-100/50 to-purple-100/50 backdrop-blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">

        <!-- Hearts Animation -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-10 left-10 text-pink-300 text-4xl animate-bounce" style="animation-delay: 0s;">♡</div>
            <div class="absolute top-20 right-20 text-rose-300 text-3xl animate-bounce" style="animation-delay: 0.5s;">♡</div>
            <div class="absolute bottom-20 left-1/4 text-purple-300 text-2xl animate-bounce" style="animation-delay: 1s;">♡</div>
        </div>

        <h1 class="font-heading text-6xl md:text-7xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-600 via-rose-500 to-purple-600 mb-6">
            Places We'll Go Together
        </h1>

        <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Every place we dream of visiting, every moment we'll create together ✨
        </p>

        <!-- Stats -->
        <div class="flex justify-center space-x-8 text-center">
            <div class="bg-white/60 backdrop-blur-sm rounded-2xl px-8 py-4 shadow-lg">
                <div class="text-3xl font-bold text-pink-600">{{ $stats['total'] }}</div>
                <div class="text-sm text-gray-600 uppercase tracking-wide">Total Dreams</div>
            </div>

            <div class="bg-white/60 backdrop-blur-sm rounded-2xl px-8 py-4 shadow-lg">
                <div class="text-3xl font-bold text-green-600">{{ $stats['visited'] }}</div>
                <div class="text-sm text-gray-600 uppercase tracking-wide">Visited</div>
            </div>

            <div class="bg-white/60 backdrop-blur-sm rounded-2xl px-8 py-4 shadow-lg">
                <div class="text-3xl font-bold text-purple-600">{{ $stats['pending'] }}</div>
                <div class="text-sm text-gray-600 uppercase tracking-wide">Upcoming</div>
            </div>
        </div>

    </div>
</header>

<!-- Filter Buttons -->
<div class="flex justify-center space-x-4 mb-8">
    <a href="? filter=all" class="px-4 py-2 bg-white rounded-lg shadow hover:bg-pink-50 transition">All</a>
    <a href="? filter=pending" class="px-4 py-2 bg-white rounded-lg shadow hover:bg-pink-50 transition">Pending</a>
    <a href="?filter=visited" class="px-4 py-2 bg-white rounded-lg shadow hover:bg-pink-50 transition">Visited</a>
</div>

<!-- Wishlist Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    @if($wishlists->isEmpty())

        <!-- Empty State -->
        <div class="text-center py-20">
            <div class="text-8xl mb-6">💭</div>
            <h3 class="text-2xl font-semibold text-gray-700 mb-2">No dreams yet... </h3>
            <p class="text-gray-500">Start adding places you want to visit together! </p>
        </div>

    @else

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($wishlists as $wishlist)
                <div class="bg-white rounded-3xl overflow-hidden shadow-lg card-hover group">

                    <!-- Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $wishlist->image_url }}"
                             alt="{{ $wishlist->name }}"
                             class="w-full h-full object-cover transition duration-500 group-hover:scale-110">

                        <!-- Status Badge -->
                        <div class="absolute top-4 right-4">
                            {!! $wishlist->status_badge !!}
                        </div>

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="font-heading text-2xl font-bold text-gray-800 mb-2 group-hover:text-pink-600 transition">
                            {{ $wishlist->name }}
                        </h3>

                        <div class="flex items-center text-gray-500 mb-3">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-sm">{{ $wishlist->location }}</span>
                        </div>

                        @if($wishlist->description)
                            <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                                {{ $wishlist->description }}
                            </p>
                        @endif

                        {{-- 👇 TARUH KODE DI SINI 👇 --}}
                        <!-- Visited Date (jika sudah dikunjungi) -->
                        @if($wishlist->status === 'visited' && $wishlist->visited_at)
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <p class="text-xs text-green-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Visited on {{ $wishlist->visited_at->format('F d, Y') }}
                                </p>
                            </div>
                        @endif
                        {{-- 👆 SAMPAI DI SINI 👆 --}}

                    </div>

                </div>
            @endforeach

        </div>

    @endif

</section>

<!-- Footer -->
<footer class="text-center py-12 border-t border-pink-200/50">
    <p class="text-gray-500 mb-2">Made with 💕 by our love story</p>
    <a href="{{ route('login') }}" class="text-pink-600 hover:text-pink-700 text-sm font-medium">Admin Login</a>
</footer>

@endsection
