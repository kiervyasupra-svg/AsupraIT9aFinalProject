<?php
// FILE: app/Http/Controllers/PostController.php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Post::with('user')
            ->active()
            ->orderBy('created_at', 'desc');

        // Filter by type
        if ($request->filled('type') && in_array($request->type, ['lost', 'found'])) {
            $query->where('type', $request->type);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $posts = $query->paginate(10)->appends($request->query());

        $categories = ['Electronics', 'Wallet/Purse', 'Keys', 'Phone', 'Bag/Backpack',
            'Jewelry', 'Clothing', 'Documents/ID', 'Pet', 'Toy', 'Books', 'Other'];

        return view('posts.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $this->authorize('create', Post::class);
        $categories = ['Electronics', 'Wallet/Purse', 'Keys', 'Phone', 'Bag/Backpack',
            'Jewelry', 'Clothing', 'Documents/ID', 'Pet', 'Toy', 'Books', 'Other'];
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $validated = $request->validate([
            'type'          => 'required|in:lost,found',
            'title'         => 'required|string|min:3|max:100',
            'description'   => 'required|string|min:10|max:2000',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'date_occurred' => 'required|date|before_or_equal:today',
            'location'      => 'required|string|max:200',
            'contact_name'  => 'required|string|max:100',
            'contact_email' => 'required|email|max:150',
            'contact_phone' => 'nullable|string|max:20',
            'category'      => 'nullable|string|max:50',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create([
            ...$validated,
            'user_id' => Auth::id(),
            'image'   => $imagePath,
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Your post has been published successfully!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'claims.user']);
        $userClaim = null;
        if (Auth::check()) {
            $userClaim = $post->claims()->where('user_id', Auth::id())->first();
        }
        return view('posts.show', compact('post', 'userClaim'));
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        $categories = ['Electronics', 'Wallet/Purse', 'Keys', 'Phone', 'Bag/Backpack',
            'Jewelry', 'Clothing', 'Documents/ID', 'Pet', 'Toy', 'Books', 'Other'];
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'type'          => 'required|in:lost,found',
            'title'         => 'required|string|min:3|max:100',
            'description'   => 'required|string|min:10|max:2000',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'date_occurred' => 'required|date|before_or_equal:today',
            'location'      => 'required|string|max:200',
            'contact_name'  => 'required|string|max:100',
            'contact_email' => 'required|email|max:150',
            'contact_phone' => 'nullable|string|max:20',
            'category'      => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    public function resolve(Post $post)
    {
        $this->authorize('resolve', $post);

        $post->update(['status' => 'resolved']);

        return back()->with('success', 'Post marked as resolved!');
    }

    public function dashboard()
    {
        $user = Auth::user();

        $myPosts = Post::where('user_id', $user->id)
            ->withCount('claims')
            ->orderBy('created_at', 'desc')
            ->get();

        $myClaims = \App\Models\Claim::where('user_id', $user->id)
            ->with('post')
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingClaimsOnMyPosts = \App\Models\Claim::whereHas('post', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'pending')->with(['post', 'user'])->get();

        return view('dashboard', compact('myPosts', 'myClaims', 'pendingClaimsOnMyPosts'));
    }
}