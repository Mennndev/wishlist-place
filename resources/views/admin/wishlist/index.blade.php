@extends('layouts.admin')

@section('title', 'Manage Wishlist')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Manage Wishlist</h1>
            <p class="text-gray-600 mt-1">All your dream places in one place</p>
        </div>
    <!-- Di admin/wishlist/index.blade.php -->
    <form method="GET" class="mb-6">
    <input type="text" name="search" placeholder="Search places..."
           class="w-full px-4 py-3 border rounded-xl">
    </form>

        <a href="{{ route('admin. wishlist.create') }}"
           class="inline-flex items-center space-x-2 bg-gradient-to-r from-pink-600 to-rose-600 text-white px-6 py-3 rounded-xl hover:from-pink-700 hover:to-rose-700 transition shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Add New Place</span>
        </a>
    </div>

    <!-- Grid -->
    @if($wishlists->isEmpty())

        <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
            <div class="text-6xl mb-4">💭</div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No wishlists yet</h3>
            <p class="text-gray-500 mb-6">Start adding places you want to visit together!</p>
            <a href="{{ route('admin.wishlist.create') }}"
               class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                Add Your First Place
            </a>
        </div>

    @else

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($wishlists as $wishlist)
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-lg transition">

                    <!-- Image -->
                    <div class="relative h-48">
                        <img src="{{ $wishlist->image_url }}"
                             alt="{{ $wishlist->name }}"
                             class="w-full h-full object-cover">

                        <!-- Status Badge -->
                        <div class="absolute top-3 right-3">
                            {!! $wishlist->status_badge !!}
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">{{ $wishlist->name }}</h3>
                        <p class="text-sm text-gray-600 mb-3">📍 {{ $wishlist->location }}</p>

                        <!-- Tambahkan di dalam card, setelah location -->
                    @if($wishlist->visited_at)
                        <p class="text-xs text-green-600 mt-1">
                            🗓️ Visited: {{ $wishlist->visited_at->format('d M Y') }}
                        </p>
                    @endif

                        @if($wishlist->description)
                            <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $wishlist->description }}</p>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center space-x-2">

                            <!-- Toggle Status -->
                            <form method="POST" action="{{ route('admin.wishlist.toggle', $wishlist) }}">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-2 text-xs font-medium rounded-lg transition {{ $wishlist->status === 'visited' ? 'bg-gray-100 text-gray-600 hover:bg-gray-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                    {{ $wishlist->status === 'visited' ? 'Mark Pending' : 'Mark Visited' }}
                                </button>
                            </form>

                            <!-- Edit -->
                            <a href="{{ route('admin.wishlist.edit', $wishlist) }}"
                               class="px-3 py-2 bg-blue-100 text-blue-700 text-xs font-medium rounded-lg hover:bg-blue-200 transition">
                                Edit
                            </a>

                            <!-- Delete -->
                            <form method="POST"
                                  action="{{ route('admin.wishlist. destroy', $wishlist) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this place?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-2 bg-red-100 text-red-700 text-xs font-medium rounded-lg hover:bg-red-200 transition">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $wishlists->links() }}
        </div>

    @endif

</div>

@endsection
