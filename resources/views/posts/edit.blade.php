@extends('layouts.app')
@section('title', 'Edit Post')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Post
    </a>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="font-display text-2xl font-bold text-gray-900">Edit Post</h1>
            <p class="text-sm text-gray-500 mt-1">Update your lost or found item report.</p>
        </div>

        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <!-- Post Type -->
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Post Type *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="lost" class="peer sr-only" {{ old('type', $post->type) === 'lost' ? 'checked' : '' }} required>
                        <div class="border-2 border-gray-200 peer-checked:border-red-400 peer-checked:bg-red-50 rounded-xl p-4 text-center transition">
                            <span class="text-2xl">🔍</span>
                            <p class="font-semibold text-gray-800 mt-1">I Lost Something</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="found" class="peer sr-only" {{ old('type', $post->type) === 'found' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 peer-checked:border-green-400 peer-checked:bg-green-50 rounded-xl p-4 text-center transition">
                            <span class="text-2xl">✅</span>
                            <p class="font-semibold text-gray-800 mt-1">I Found Something</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Item Title *</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                       class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category</label>
                <select name="category" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select a category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $post->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description *</label>
                <textarea name="description" required rows="4"
                          class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('description', $post->description) }}</textarea>
                @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Current Image -->
            @if($post->image)
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Current Photo</label>
                <img src="{{ $post->image_url }}" alt="Current image" class="h-32 rounded-xl object-cover">
                <p class="text-xs text-gray-500 mt-1">Upload a new image below to replace it.</p>
            </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ $post->image ? 'Replace Photo' : 'Item Photo' }}</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-gray-500 border border-gray-200 rounded-xl px-3 py-2 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Date *</label>
                    <input type="date" name="date_occurred" required value="{{ old('date_occurred', $post->date_occurred->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Location *</label>
                    <input type="text" name="location" value="{{ old('location', $post->location) }}" required
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mb-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Contact Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                        <input type="text" name="contact_name" required value="{{ old('contact_name', $post->contact_name) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" name="contact_email" required value="{{ old('contact_email', $post->contact_email) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $post->contact_phone) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                    Save Changes
                </button>
                <a href="{{ route('posts.show', $post) }}" class="px-6 py-3 border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection