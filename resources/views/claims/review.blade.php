@extends('layouts.app')
@section('title', 'Review Claims')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Post
    </a>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6 shadow-sm">
        <h1 class="font-display text-xl font-bold text-gray-900 mb-1">Review Claims</h1>
        <p class="text-sm text-gray-500">For: <strong>{{ $post->title }}</strong></p>

        @if($post->isResolved())
        <div class="mt-3 p-3 bg-green-50 rounded-xl">
            <p class="text-sm text-green-700 font-medium">✅ This item has been returned to its owner. No further action needed.</p>
        </div>
        @endif
    </div>

    @forelse($claims as $claim)
    <div class="bg-white rounded-2xl border {{ $claim->isAccepted() ? 'border-green-300' : ($claim->isRejected() ? 'border-red-200' : 'border-gray-200') }} p-5 mb-4 shadow-sm">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
                <img src="{{ $claim->user->avatar_url }}" alt="{{ $claim->user->name }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-gray-200">
                <div>
                    <p class="font-semibold text-gray-900">{{ $claim->full_name }}</p>
                    <p class="text-xs text-gray-500">@{{ $claim->user->name }} • Submitted {{ $claim->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full
                {{ $claim->isPending() ? 'badge-pending' : '' }}
                {{ $claim->isAccepted() ? 'badge-accepted' : '' }}
                {{ $claim->isRejected() ? 'badge-rejected' : '' }}">
                {{ strtoupper($claim->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div class="bg-gray-50 rounded-xl p-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Date Lost</p>
                <p class="text-sm text-gray-900">{{ $claim->date_lost->format('F d, Y') }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Contact</p>
                <p class="text-sm text-gray-900">{{ $claim->contact_email }}</p>
                @if($claim->contact_phone)
                <p class="text-sm text-gray-700">{{ $claim->contact_phone }}</p>
                @endif
            </div>
        </div>

        <div class="mb-3">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Item Description</p>
            <p class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3">{{ $claim->item_description }}</p>
        </div>

        <div class="mb-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Proof / Unique Details</p>
            <p class="text-sm text-gray-700 bg-blue-50 rounded-xl p-3 border border-blue-100">{{ $claim->proof_details }}</p>
        </div>

        @if($claim->rejection_reason)
        <div class="mb-4 p-3 bg-red-50 rounded-xl">
            <p class="text-xs font-semibold text-red-600 mb-0.5">Rejection Reason</p>
            <p class="text-sm text-red-700">{{ $claim->rejection_reason }}</p>
        </div>
        @endif

        <!-- Actions -->
        @if($claim->isPending() && $post->isActive())
        <div class="flex flex-wrap gap-3 pt-3 border-t border-gray-100" x-data="{ showReject: false }">
            <form action="{{ route('claims.accept', $claim) }}" method="POST">
                @csrf
                <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition"
                        onclick="return confirm('Are you sure? Accepting this claim will mark the item as returned and reject all other claims.')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Accept — This is the Owner
                </button>
            </form>

            <button @click="showReject = !showReject"
                    class="flex items-center gap-2 px-4 py-2 border border-red-200 text-red-600 text-sm font-medium rounded-xl hover:bg-red-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Reject Claim
            </button>

            <div x-show="showReject" x-cloak class="w-full mt-2">
                <form action="{{ route('claims.reject', $claim) }}" method="POST">
                    @csrf
                    <div class="flex gap-3">
                        <input type="text" name="rejection_reason"
                               placeholder="Reason for rejection (optional)"
                               class="flex-1 px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-400">
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                            Confirm Rejection
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
        <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <p class="font-medium text-gray-700">No claims submitted yet</p>
        <p class="text-sm text-gray-500 mt-1">When someone claims this item, you'll see their details here.</p>
    </div>
    @endforelse
</div>
@endsection