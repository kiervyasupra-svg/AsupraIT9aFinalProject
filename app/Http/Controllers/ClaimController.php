<?php
// FILE: app/Http/Controllers/ClaimController.php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Post $post)
    {
        // Only allow claiming on found items that are active
        if (!$post->isFound() || !$post->isActive()) {
            return back()->with('error', 'This item cannot be claimed.');
        }

        // Prevent the finder from claiming their own post
        if ($post->user_id === Auth::id()) {
            return back()->with('error', 'You cannot claim your own post.');
        }

        // Prevent duplicate claims
        $existing = Claim::where('post_id', $post->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already submitted a claim for this item.');
        }

        $validated = $request->validate([
            'full_name'        => 'required|string|max:100',
            'item_description' => 'required|string|min:10|max:1000',
            'proof_details'    => 'required|string|min:10|max:1000',
            'date_lost'        => 'required|date|before_or_equal:today',
            'contact_email'    => 'required|email|max:150',
            'contact_phone'    => 'nullable|string|max:20',
        ]);

        Claim::create([
            ...$validated,
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'status'  => 'pending',
        ]);

        return back()->with('success', 'Your claim has been submitted! The finder will review it shortly.');
    }

    public function review(Post $post)
    {
        // Only the post owner (finder) can review claims
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $claims = $post->claims()->with('user')->orderBy('created_at', 'desc')->get();
        return view('claims.review', compact('post', 'claims'));
    }

    public function accept(Claim $claim)
    {
        $this->authorize('review', $claim);

        // Only one claim can be accepted per post
        if ($claim->post->claims()->where('status', 'accepted')->exists()) {
            return back()->with('error', 'A claim has already been accepted for this item.');
        }

        $claim->update(['status' => 'accepted']);

        // Mark the post as resolved
        $claim->post->update(['status' => 'resolved']);

        // Reject all other pending claims
        $claim->post->claims()
            ->where('id', '!=', $claim->id)
            ->where('status', 'pending')
            ->update([
                'status'           => 'rejected',
                'rejection_reason' => 'Another claimant was verified as the owner.',
            ]);

        return back()->with('success', 'Claim accepted! The item has been marked as returned. All other claims have been rejected.');
    }

    public function reject(Request $request, Claim $claim)
    {
        $this->authorize('review', $claim);

        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $claim->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason ?? 'Your claim did not match the item details.',
        ]);

        return back()->with('success', 'Claim rejected.');
    }
}