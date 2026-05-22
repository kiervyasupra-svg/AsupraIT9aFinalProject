{{-- FILE: resources/views/profile/show.blade.php --}}
@extends('layouts.app')
@section('title', $user->name . "'s Profile")

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <!-- Profile Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
        <div class="h-24 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
        <div class="px-6 pb-6">
            <div class="flex items-end justify-between -mt-12 mb-4">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     class="w-20 h-20 rounded-2xl object-cover border-4 border-white shadow-md">
                @auth
                @if(auth()->id() === $user->id)
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                    Edit Profile
                </a>
                @endif
                @endauth
            </div>
            <h1 class="font-display text-xl font-bold text-gray-900">{{ $user->name }}</h1>
            @if($user->bio)
            <p class="text-sm text-gray-600 mt-1">{{ $user->bio }}</p>
            @endif
            <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
                <span>📍 Member since {{ $user->created_at->format('M Y') }}</span>
                @if($user->phone)
                <span>📞 {{ $user->phone }}</span>
                @endif
            </div>
            <div class="flex gap-4 mt-4">
                <div class="text-center">
                    <p class="font-bold text-gray-900">{{ $user->posts->count() }}</p>
                    <p class="text-xs text-gray-500">Total Posts</p>
                </div>
                <div class="text-center">
                    <p class="font-bold text-green-700">{{ $user->posts->where('status','resolved')->count() }}</p>
                    <p class="text-xs text-gray-500">Resolved</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts -->
    <h2 class="font-display text-lg font-bold text-gray-900 mb-4">Posts by {{ $user->name }}</h2>

    @forelse($posts as $post)
    <div class="post-card bg-white rounded-2xl border border-gray-200 overflow-hidden mb-3 shadow-sm hover:shadow-md">
        <div class="flex">
            @if($post->image)
            <a href="{{ route('posts.show', $post) }}" class="flex-shrink-0">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-24 h-24 object-cover">
            </a>
            @endif
            <div class="flex-1 p-4 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $post->isLost() ? 'badge-lost' : 'badge-found' }}">
                        {{ $post->isLost() ? 'LOST' : 'FOUND' }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                </div>
                <a href="{{ route('posts.show', $post) }}">
                    <h3 class="font-medium text-gray-900 hover:text-blue-600 transition mt-1">{{ $post->title }}</h3>
                </a>
                <p class="text-xs text-gray-500 mt-0.5">{{ $post->location }}</p>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-10 text-gray-500">No posts yet.</div>
    @endforelse

    {{ $posts->links() }}
</div>
@endsection