@extends('layouts.app')
@section('title', 'Feed')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Sidebar / Filters -->
        <aside class="lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-gray-200 p-5 sticky top-24">
                <h2 class="font-display text-base font-semibold text-gray-900 mb-4">Filter Posts</h2>

                <form action="{{ route('posts.index') }}" method="GET" id="filter-form">
                    <!-- Search (mobile) -->
                    <div class="lg:hidden mb-4">
                        <label class="block text-xs font-medium text-gray-600 mb-1.5 uppercase tracking-wide">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Keywords..."
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Post Type -->
                    <div class="mb-4">
                        <label class="block text-xs font-medium text-gray-600 mb-2 uppercase tracking-wide">Post Type</label>
                        <div class="flex gap-2">
                            <a href="{{ route('posts.index', array_merge(request()->except('type'), ['type' => ''])) }}"
                               class="flex-1 text-center py-1.5 text-xs font-medium rounded-lg transition
                               {{ !request('type') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                All
                            </a>
                            <a href="{{ route('posts.index', array_merge(request()->except('type'), ['type' => 'lost'])) }}"
                               class="flex-1 text-center py-1.5 text-xs font-medium rounded-lg transition
                               {{ request('type') === 'lost' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                Lost
                            </a>
                            <a href="{{ route('posts.index', array_merge(request()->except('type'), ['type' => 'found'])) }}"
                               class="flex-1 text-center py-1.5 text-xs font-medium rounded-lg transition
                               {{ request('type') === 'found' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                Found
                            </a>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="block text-xs font-medium text-gray-600 mb-1.5 uppercase tracking-wide">Category</label>
                        <select name="category" onchange="this.form.submit()"
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Location Filter -->
                    <div class="mb-4">
                        <label class="block text-xs font-medium text-gray-600 mb-1.5 uppercase tracking-wide">Location</label>
                        <input type="text" name="location" value="{{ request('location') }}"
                               placeholder="Filter by area..."
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition">
                            Apply
                        </button>
                        <a href="{{ route('posts.index') }}"
                           class="py-2 px-3 bg-gray-100 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-200 transition">
                            Clear
                        </a>
                    </div>
                </form>

                <!-- Quick stats -->
                <div class="mt-5 pt-5 border-t border-gray-100">
                    <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-3">Community Stats</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-red-50 rounded-xl p-3 text-center">
                            <p class="text-lg font-bold text-red-700">{{ \App\Models\Post::where('type','lost')->active()->count() }}</p>
                            <p class="text-xs text-red-600">Lost Items</p>
                        </div>
                        <div class="bg-green-50 rounded-xl p-3 text-center">
                            <p class="text-lg font-bold text-green-700">{{ \App\Models\Post::where('type','found')->active()->count() }}</p>
                            <p class="text-xs text-green-600">Found Items</p>
                        </div>
                        <div class="col-span-2 bg-blue-50 rounded-xl p-3 text-center">
                            <p class="text-lg font-bold text-blue-700">{{ \App\Models\Post::where('status','resolved')->count() }}</p>
                            <p class="text-xs text-blue-600">Successfully Returned ✓</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            @guest
            <div class="mt-4 bg-blue-600 rounded-2xl p-5 text-white">
                <h3 class="font-semibold text-base mb-1">Lost something?</h3>
                <p class="text-sm text-blue-100 mb-3">Create a free post and let the community help you find it.</p>
                <a href="{{ route('register') }}"
                   class="block text-center bg-white text-blue-600 text-sm font-semibold py-2 rounded-xl hover:bg-blue-50 transition">
                    Get Started Free
                </a>
            </div>
            @endguest
        </aside>

        <!-- Main Feed -->
        <div class="flex-1 min-w-0">
            <!-- Header -->
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h1 class="font-display text-xl font-bold text-gray-900">
                        @if(request('type') === 'lost') Lost Items
                        @elseif(request('type') === 'found') Found Items
                        @elseif(request('search')) Results for "{{ request('search') }}"
                        @else Community Feed
                        @endif
                    </h1>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $posts->total() }} post{{ $posts->total() !== 1 ? 's' : '' }}</p>
                </div>
                @auth
                <a href="{{ route('posts.create') }}"
                   class="flex items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-full hover:bg-blue-700 transition sm:hidden">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Post
                </a>
                @endauth
            </div>

            <!-- Posts Grid -->
            @forelse($posts as $post)
            <div class="post-card bg-white rounded-2xl border border-gray-200 overflow-hidden mb-4 shadow-sm hover:shadow-md">
                <div class="flex">
                    <!-- Image -->
                    @if($post->image)
                    <a href="{{ route('posts.show', $post) }}" class="flex-shrink-0">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}"
                             class="w-32 h-32 sm:w-40 sm:h-40 object-cover">
                    </a>
                    @endif

                    <!-- Content -->
                    <div class="flex-1 p-4 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                    {{ $post->isLost() ? 'badge-lost' : 'badge-found' }}">
                                    {{ $post->isLost() ? '🔍 LOST' : '✅ FOUND' }}
                                </span>
                                @if($post->category)
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">{{ $post->category }}</span>
                                @endif
                                @if($post->isResolved())
                                    <span class="text-xs px-2 py-0.5 badge-resolved rounded-full">✓ Resolved</span>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400 whitespace-nowrap">{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        <a href="{{ route('posts.show', $post) }}">
                            <h2 class="mt-2 font-semibold text-gray-900 hover:text-blue-600 transition line-clamp-1">
                                {{ $post->title }}
                            </h2>
                        </a>

                        <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $post->description }}</p>

                        <div class="mt-2 flex items-center gap-3 text-xs text-gray-500 flex-wrap">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ Str::limit($post->location, 30) }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $post->date_occurred->format('M d, Y') }}
                            </span>
                        </div>

                        <div class="mt-3 flex items-center justify-between">
                            <a href="{{ route('profile.show', $post->user_id) }}" class="flex items-center gap-2">
                                <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                                     class="w-6 h-6 rounded-full object-cover">
                                <span class="text-xs text-gray-500 hover:text-blue-600 transition">{{ $post->user->name }}</span>
                            </a>

                            <div class="flex items-center gap-2">
                                @if($post->claims_count ?? $post->claims->count())
                                    <span class="text-xs text-gray-400">{{ $post->claims_count ?? $post->claims->count() }} claim(s)</span>
                                @endif
                                <a href="{{ route('posts.show', $post) }}"
                                   class="text-xs font-medium text-blue-600 hover:text-blue-700 transition">
                                    View →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-1">No posts found</h3>
                <p class="text-sm text-gray-500 mb-4">
                    @if(request()->hasAny(['search','type','category','location']))
                        Try adjusting your filters or search terms.
                    @else
                        Be the first to report a lost or found item!
                    @endif
                </p>
                @auth
                <a href="{{ route('posts.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition">
                    Create a Post
                </a>
                @endauth
            </div>
            @endforelse

            <!-- Pagination -->
            @if($posts->hasPages())
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection