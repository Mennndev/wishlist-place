@extends('layouts.admin')

@section('title', 'Edit Place')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Place</h1>
        <p class="text-gray-600 mt-1">Update details for:  <strong>{{ $wishlist->name }}</strong></p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm p-8">

        <form method="POST" action="{{ route('admin.wishlist. update', $wishlist) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Place Name *</label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name', $wishlist->name) }}"
                       required
                       placeholder="e.g., Santorini, Greece"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus: ring-pink-500 focus: border-transparent transition @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                <input type="text"
                       name="location"
                       id="location"
                       value="{{ old('location', $wishlist->location) }}"
                       required
                       placeholder="e.g., Greece, Europe"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition @error('location') border-red-500 @enderror">
                @error('location')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description"
                          id="description"
                          rows="4"
                          placeholder="Why do you want to visit this place?"
                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus: ring-pink-500 focus: border-transparent transition @error('description') border-red-500 @enderror">{{ old('description', $wishlist->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image Preview -->
            @if($wishlist->image)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                    <div class="relative inline-block">
                        <img src="{{ $wishlist->image_url }}"
                             alt="{{ $wishlist->name }}"
                             class="w-48 h-32 object-cover rounded-xl border-2 border-gray-200">
                    </div>
                </div>
            @endif

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $wishlist->image ? 'Change Image' : 'Upload Image' }}
                </label>
                <input type="file"
                       name="image"
                       id="image"
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition @error('image') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Max 2MB.  Supported formats: JPEG, PNG, JPG, WEBP</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status & Priority -->
            <div class="grid grid-cols-1 md: grid-cols-2 gap-6">

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select name="status"
                            id="status"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus: ring-2 focus:ring-pink-500 focus:border-transparent transition @error('status') border-red-500 @enderror">
                        <option value="pending" {{ old('status', $wishlist->status) === 'pending' ? 'selected' : '' }}>♡ Dreaming</option>
                        <option value="visited" {{ old('status', $wishlist->status) === 'visited' ? 'selected' : '' }}>✓ Visited</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority (0-100)</label>
                    <input type="number"
                           name="priority"
                           id="priority"
                           value="{{ old('priority', $wishlist->priority) }}"
                           min="0"
                           max="100"
                           placeholder="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition @error('priority') border-red-500 @enderror">
                    <p class="text-xs text-gray-500 mt-1">Higher priority shows first</p>
                    @error('priority')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('admin.wishlist.index') }}"
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-pink-600 to-rose-600 text-white rounded-xl hover:from-pink-700 hover:to-rose-700 transition shadow-lg">
                    💖 Update Wishlist
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

