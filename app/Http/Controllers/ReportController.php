<?php
// FILE: app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Post $post)
    {
        // Prevent reporting own post
        if ($post->user_id === Auth::id()) {
            return back()->with('error', 'You cannot report your own post.');
        }

        // Prevent duplicate reports
        $existing = Report::where('post_id', $post->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already reported this post.');
        }

        $request->validate([
            'reason'  => 'required|string|in:fake,inappropriate,spam,duplicate,other',
            'details' => 'nullable|string|max:500',
        ]);

        Report::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'reason'  => $request->reason,
            'details' => $request->details,
        ]);

        return back()->with('success', 'Report submitted. Our team will review it shortly.');
    }
}