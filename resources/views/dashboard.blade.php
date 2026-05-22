@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-gray-900">My Dashboard</h1>
            <p class="text-sm text-gray-500 mt-0.5">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('posts.create') }}"
           class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Post
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-8">
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <p class="text-2xl font-bold text-gray-900">{{ $myPosts->count() }}</p>
            <p class="text-xs text-gray-500 mt-0.5">My Posts</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <p class="text-2xl font-bold text-blue-700">{{ $myClaims->count() }}</p>
            <p class="text-xs text-gray-500 mt-0.5">My Claims</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <p class="text-2xl font-bold text-yellow-600">{{ $pendingClaimsOnMyPosts->count() }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Pending Reviews</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <p class="text-2xl font-bold text-green-700">{{ $myPosts->where('status','resolved')->count() }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Resolved</p>
        </div>
    </div>

    <!-- Pending Claims Alert -->
    @if($pendingClaimsOnMyPosts->count() > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mb-6">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p class="font-semibold text-yellow-800">{{ $pendingClaimsOnMyPosts->count() }} pending claim(s) to review</p>
                <p class="text-sm text-yellow-700 mt-0.5">Someone has submitted a claim on your found item(s). Review them to help return the item to its owner.</p>
                <div class="mt-3 space-y-2">
                    @foreach($pendingClaimsOnMyPosts->groupBy('post_id') as $postId => $claims)
                    @php $firstClaim = $claims->first(); @endphp
                    <a href="{{ route('claims.review', $firstClaim->post) }}"
                       class="inline-flex items-center gap-2 text-xs font-medium text-yellow-800 bg-yellow-100 hover:bg-yellow-200 px-3 py-1.5 rounded-lg transition">
                        Review {{ $claims->count() }} claim(s) for: {{ $firstClaim->post->title }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Tabs -->
    <div x-data="{ tab: 'posts' }">
        <div class="flex border-b border-gray-200 mb-5">
            <button @click="tab = 'posts'" :class="tab === 'posts' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
                    class="px-4 py-3 text-sm font-medium border-b-2 transition">
                My Posts ({{ $myPosts->count() }})
            </button>
            <button @click="tab = 'claims'" :class="tab === 'claims' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
                    class="px-4 py-3 text-sm font-medium border-b-2 transition">
                My Claims ({{ $myClaims->count() }})
            </button>
        </div>

        <!-- My Posts Tab -->
        <div x-show="tab === 'posts'">
            @forelse($myPosts as $post)
            <div class="bg-white rounded-2xl border border-gray-200 p-4 mb-3 flex items-start gap-4">
                @if($post->image)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                @endif
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $post->isLost() ? 'badge-lost' : 'badge-found' }}">
                                {{ $post->isLost() ? 'LOST' : 'FOUND' }}
                            </span>
                            <span class="text-xs px-2 py-0.5 rounded-full ml-1
                                {{ $post->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $post->status === 'resolved' ? 'badge-resolved' : '' }}
                                {{ $post->status === 'removed' ? 'bg-gray-100 text-gray-600' : '' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <h3 class="font-medium text-gray-900 mt-1">
                        <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600 transition">{{ $post->title }}</a>
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $post->location }} • {{ $post->claims_count }} claim(s)</p>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    @if($post->isFound() && $post->isActive())
                    <a href="{{ route('claims.review', $post) }}"
                       class="text-xs px-3 py-1.5 bg-blue-50 text-blue-700 font-medium rounded-lg hover:bg-blue-100 transition whitespace-nowrap">
                        Claims
                    </a>
                    @endif
                    <a href="{{ route('posts.edit', $post) }}"
                       class="text-xs px-3 py-1.5 border border-gray-200 text-gray-600 font-medium rounded-lg hover:bg-gray-50 transition">
                        Edit
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <p class="text-gray-500 mb-3">You haven't created any posts yet.</p>
                <a href="{{ route('posts.create') }}" class="text-sm font-medium text-blue-600 hover:underline">Create your first post →</a>
            </div>
            @endforelse
        </div>

        <!-- My Claims Tab -->
        <div x-show="tab === 'claims'" x-cloak>
            @forelse($myClaims as $claim)
            <div class="bg-white rounded-2xl border border-gray-200 p-4 mb-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-gray-500 mb-0.5">Claim on:</p>
                        <a href="{{ route('posts.show', $claim->post) }}" class="font-medium text-gray-900 hover:text-blue-600 transition">
                            {{ $claim->post->title }}
                        </a>
                        <p class="text-xs text-gray-500 mt-0.5">Submitted {{ $claim->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full flex-shrink-0
                        {{ $claim->isPending() ? 'badge-pending' : '' }}
                        {{ $claim->isAccepted() ? 'badge-accepted' : '' }}
                        {{ $claim->isRejected() ? 'badge-rejected' : '' }}">
                        {{ ucfirst($claim->status) }}
                    </span>
                </div>
                @if($claim->isRejected() && $claim->rejection_reason)
                <p class="mt-2 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-lg">
                    Reason: {{ $claim->rejection_reason }}
                </p>
                @endif
                @if($claim->isAccepted())
                <div class="mt-2 p-2.5 bg-green-50 rounded-lg">
                    <p class="text-xs text-green-700 font-medium">✅ Your claim was accepted! Contact the finder to arrange pickup.</p>
                    <p class="text-xs text-green-600 mt-1">{{ $claim->post->contact_email }} {{ $claim->post->contact_phone ? '• ' . $claim->post->contact_phone : '' }}</p>
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-12">
                <p class="text-gray-500">You haven't submitted any claims yet.</p>
                <a href="{{ route('posts.index', ['type' => 'found']) }}" class="text-sm font-medium text-blue-600 hover:underline mt-2 inline-block">Browse found items →</a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection