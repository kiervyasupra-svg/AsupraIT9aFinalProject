@extends('layouts.app')
@section('title', 'Create Post')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Feed
    </a>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="font-display text-2xl font-bold text-gray-900">Create a Post</h1>
            <p class="text-sm text-gray-500 mt-1">Help the community by reporting a lost or found item.</p>
        </div>

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Post Type -->
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Post Type *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="lost" class="peer sr-only" {{ old('type') === 'lost' ? 'checked' : '' }} required>
                        <div class="border-2 border-gray-200 peer-checked:border-red-400 peer-checked:bg-red-50 rounded-xl p-4 text-center transition">
                            <span class="text-2xl">🔍</span>
                            <p class="font-semibold text-gray-800 mt-1">I Lost Something</p>
                            <p class="text-xs text-gray-500">Report an item you've lost</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="found" class="peer sr-only" {{ old('type') === 'found' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 peer-checked:border-green-400 peer-checked:bg-green-50 rounded-xl p-4 text-center transition">
                            <span class="text-2xl">✅</span>
                            <p class="font-semibold text-gray-800 mt-1">I Found Something</p>
                            <p class="text-xs text-gray-500">Report an item you've found</p>
                        </div>
                    </label>
                </div>
                @error('type') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Title -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Item Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="e.g., Black iPhone 14, Blue Nike Backpack..."
                       class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-400 @enderror">
                @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Category -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category</label>
                <select name="category" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select a category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description *</label>
                <textarea name="description" required rows="4"
                          placeholder="Describe the item in detail — color, brand, distinguishing marks, what was inside, etc."
                          class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image Upload -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Item Photo</label>
                <div x-data="{ preview: null }" class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-blue-400 transition">
                    <input type="file" name="image" accept="image/*" class="sr-only" id="imageUpload"
                           @change="preview = URL.createObjectURL($event.target.files[0])">
                    <label for="imageUpload" class="cursor-pointer">
                        <template x-if="!preview">
                            <div>
                                <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm text-gray-500">Click to upload a photo</p>
                                <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, WEBP up to 5MB</p>
                            </div>
                        </template>
                        <template x-if="preview">
                            <div>
                                <img :src="preview" class="max-h-48 mx-auto rounded-xl object-cover mb-2">
                                <p class="text-xs text-gray-500">Click to change photo</p>
                            </div>
                        </template>
                    </label>
                </div>
                @error('image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Date & Location -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Date Lost/Found *</label>
                    <input type="date" name="date_occurred" required value="{{ old('date_occurred') }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 @error('date_occurred') border-red-400 @enderror">
                    @error('date_occurred') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Location *</label>
                    <input type="text" name="location" value="{{ old('location') }}" required
                           placeholder="e.g., Robinsons Mall, Quezon City"
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 @error('location') border-red-400 @enderror">
                    @error('location') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Contact Info -->
            <div class="bg-gray-50 rounded-xl p-4 mb-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Contact Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Your Name *</label>
                        <input type="text" name="contact_name" required
                               value="{{ old('contact_name', auth()->user()->name) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white @error('contact_name') border-red-400 @enderror">
                        @error('contact_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email *</label>
                        <input type="email" name="contact_email" required
                               value="{{ old('contact_email', auth()->user()->email) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white @error('contact_email') border-red-400 @enderror">
                        @error('contact_email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone (Optional)</label>
                        <input type="text" name="contact_phone"
                               value="{{ old('contact_phone', auth()->user()->phone) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                    Publish Post
                </button>
                <a href="{{ route('posts.index') }}"
                   class="px-6 py-3 border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection