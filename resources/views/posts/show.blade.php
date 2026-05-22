@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <!-- Back -->
    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Feed
    </a>

    <!-- Post Card -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm mb-6">
        <!-- Post Image -->
        @if($post->image)
        <div class="w-full h-72 sm:h-96 bg-gray-100">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
        </div>
        @endif

        <div class="p-6">
            <!-- Badges & Status -->
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="text-sm font-bold px-3 py-1.5 rounded-full {{ $post->isLost() ? 'badge-lost' : 'badge-found' }}">
                    {{ $post->isLost() ? '🔍 LOST ITEM' : '✅ FOUND ITEM' }}
                </span>
                @if($post->category)
                    <span class="text-xs px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full">{{ $post->category }}</span>
                @endif
                @if($post->isResolved())
                    <span class="text-sm font-semibold px-3 py-1.5 badge-resolved rounded-full">✓ RESOLVED — Item Returned</span>
                @endif
                @if($post->is_flagged)
                    <span class="text-xs px-3 py-1 bg-orange-100 text-orange-700 rounded-full">⚠ Flagged for Review</span>
                @endif
            </div>

            <h1 class="font-display text-2xl font-bold text-gray-900 mb-3">{{ $post->title }}</h1>

            <!-- Author + Meta -->
            <div class="flex items-center justify-between flex-wrap gap-3 mb-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $post->user_id) }}">
                        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                             class="w-10 h-10 rounded-full object-cover border-2 border-gray-200">
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $post->user_id) }}" class="text-sm font-semibold text-gray-900 hover:text-blue-600 transition">
                            {{ $post->user->name }}
                        </a>
                        <p class="text-xs text-gray-500">Posted {{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Owner actions -->
                @auth
                @if(auth()->id() === $post->user_id || auth()->user()->isAdmin())
                <div class="flex items-center gap-2" x-data="{ showConfirm: false }">
                    @if($post->isActive())
                        <a href="{{ route('posts.edit', $post) }}"
                           class="px-3 py-1.5 text-xs font-medium border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition">
                            Edit
                        </a>
                        @if(auth()->id() === $post->user_id)
                        <form action="{{ route('posts.resolve', $post) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs font-medium bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition">
                                Mark Resolved
                            </button>
                        </form>
                        @endif
                    @endif
                    <button @click="showConfirm = true"
                            class="px-3 py-1.5 text-xs font-medium bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition">
                        Delete
                    </button>

                    <!-- Delete Confirm Modal -->
                    <div x-show="showConfirm" x-cloak
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
                        <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-xl">
                            <h3 class="font-semibold text-gray-900 mb-2">Delete this post?</h3>
                            <p class="text-sm text-gray-500 mb-5">This action cannot be undone. All claims will also be removed.</p>
                            <div class="flex gap-3">
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="flex-1">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                                        Yes, Delete
                                    </button>
                                </form>
                                <button @click="showConfirm = false" class="flex-1 py-2 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @endauth
            </div>

            <!-- Description -->
            <div class="mb-5">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-2">Description</h2>
                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $post->description }}</p>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5 p-4 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Date {{ $post->isLost() ? 'Lost' : 'Found' }}</p>
                    <p class="text-sm font-medium text-gray-900">{{ $post->date_occurred->format('F d, Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Location</p>
                    <p class="text-sm font-medium text-gray-900">{{ $post->location }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Category</p>
                    <p class="text-sm font-medium text-gray-900">{{ $post->category ?: 'Uncategorized' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Status</p>
                    <p class="text-sm font-medium text-gray-900 capitalize">{{ $post->status }}</p>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="p-4 bg-blue-50 rounded-xl mb-5">
                <h3 class="text-sm font-semibold text-blue-900 mb-3">Contact Information</h3>
                <div class="space-y-1.5">
                    <p class="text-sm text-blue-800"><strong>Name:</strong> {{ $post->contact_name }}</p>
                    <p class="text-sm text-blue-800"><strong>Email:</strong>
                        <a href="mailto:{{ $post->contact_email }}" class="hover:underline">{{ $post->contact_email }}</a>
                    </p>
                    @if($post->contact_phone)
                    <p class="text-sm text-blue-800"><strong>Phone:</strong>
                        <a href="tel:{{ $post->contact_phone }}" class="hover:underline">{{ $post->contact_phone }}</a>
                    </p>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-3">
                @auth
                    @if(auth()->id() === $post->user_id && $post->isFound())
                    <a href="{{ route('claims.review', $post) }}"
                       class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Review Claims ({{ $post->claims->count() }})
                    </a>
                    @endif

                    @if(auth()->id() !== $post->user_id && !auth()->user()->isBanned())
                        <!-- Report Button -->
                        <div x-data="{ showReport: false }">
                            <button @click="showReport = true"
                                    class="flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                                Report
                            </button>

                            <div x-show="showReport" x-cloak
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
                                <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-xl">
                                    <h3 class="font-semibold text-gray-900 mb-4">Report this post</h3>
                                    <form action="{{ route('reports.store', $post) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                                            <select name="reason" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">Select a reason</option>
                                                <option value="fake">Fake or misleading</option>
                                                <option value="inappropriate">Inappropriate content</option>
                                                <option value="spam">Spam</option>
                                                <option value="duplicate">Duplicate post</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Additional details (optional)</label>
                                            <textarea name="details" rows="2" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                                        </div>
                                        <div class="flex gap-3">
                                            <button type="submit" class="flex-1 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">Submit Report</button>
                                            <button type="button" @click="showReport = false" class="flex-1 py-2 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- CLAIM SECTION (Only for Found Items) -->
    @if($post->isFound() && $post->isActive())
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6 shadow-sm">
        <h2 class="font-display text-lg font-bold text-gray-900 mb-1">Is this your item?</h2>
        <p class="text-sm text-gray-500 mb-4">Submit a claim and the finder will review your details to verify ownership.</p>

        @auth
            @if(auth()->id() === $post->user_id)
                <p class="text-sm text-gray-500 italic">You found this item. Review claims above to find the owner.</p>
            @elseif($userClaim)
                <div class="p-4 rounded-xl
                    {{ $userClaim->isPending() ? 'bg-yellow-50 border border-yellow-200' : '' }}
                    {{ $userClaim->isAccepted() ? 'bg-green-50 border border-green-200' : '' }}
                    {{ $userClaim->isRejected() ? 'bg-red-50 border border-red-200' : '' }}">
                    <p class="font-medium text-sm
                        {{ $userClaim->isPending() ? 'text-yellow-800' : '' }}
                        {{ $userClaim->isAccepted() ? 'text-green-800' : '' }}
                        {{ $userClaim->isRejected() ? 'text-red-800' : '' }}">
                        @if($userClaim->isPending()) ⏳ Your claim is pending review.
                        @elseif($userClaim->isAccepted()) ✅ Your claim was accepted! Contact the finder to arrange pickup.
                        @elseif($userClaim->isRejected()) ❌ Your claim was rejected. {{ $userClaim->rejection_reason }}
                        @endif
                    </p>
                </div>
            @elseif(!auth()->user()->isBanned())
                <!-- Claim Form -->
                <div x-data="{ showForm: false }">
                    <button @click="showForm = !showForm"
                            class="w-full py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Claim This Item
                    </button>

                    <div x-show="showForm" x-cloak class="mt-4 border-t border-gray-100 pt-5">
                        <h3 class="font-semibold text-gray-900 mb-1">Claim Submission Form</h3>
                        <p class="text-xs text-gray-500 mb-4">Please provide accurate information. False claims may result in account suspension.</p>

                        <form action="{{ route('claims.store', $post) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                    <input type="text" name="full_name" required value="{{ old('full_name', auth()->user()->name) }}"
                                           class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @error('full_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Lost *</label>
                                    <input type="date" name="date_lost" required value="{{ old('date_lost') }}"
                                           max="{{ date('Y-m-d') }}"
                                           class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @error('date_lost') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email *</label>
                                    <input type="email" name="contact_email" required value="{{ old('contact_email', auth()->user()->email) }}"
                                           class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @error('contact_email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                                    <input type="text" name="contact_phone" value="{{ old('contact_phone', auth()->user()->phone) }}"
                                           class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Describe the item *</label>
                                    <textarea name="item_description" required rows="3"
                                              placeholder="Describe the item in detail — color, brand, size, any damage, etc."
                                              class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('item_description') }}</textarea>
                                    @error('item_description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Proof of ownership / Unique details *</label>
                                    <textarea name="proof_details" required rows="3"
                                              placeholder="Provide unique details only the real owner would know — serial number, contents inside, specific scratches, etc."
                                              class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('proof_details') }}</textarea>
                                    @error('proof_details') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="mt-4 flex gap-3">
                                <button type="submit" class="flex-1 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
                                    Submit Claim
                                </button>
                                <button type="button" @click="showForm = false" class="px-4 py-2.5 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @else
            <div class="p-4 bg-gray-50 rounded-xl text-center">
                <p class="text-sm text-gray-600">
                    <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Log in</a> or
                    <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">create an account</a> to claim this item.
                </p>
            </div>
        @endauth
    </div>
    @endif
</div>
@endsection