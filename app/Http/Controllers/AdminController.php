<?php
// FILE: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_posts'    => Post::count(),
            'active_posts'   => Post::active()->count(),
            'lost_posts'     => Post::where('type', 'lost')->active()->count(),
            'found_posts'    => Post::where('type', 'found')->active()->count(),
            'resolved_posts' => Post::where('status', 'resolved')->count(),
            'total_claims'   => Claim::count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
            'total_reports'  => Report::count(),
            'pending_reports'=> Report::where('status', 'pending')->count(),
            'banned_users'   => User::where('is_banned', true)->count(),
            'flagged_posts'  => Post::where('is_flagged', true)->count(),
        ];

        $recentPosts = Post::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        $recentReports = Report::with(['post', 'user'])->where('status', 'pending')
            ->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentReports'));
    }

    public function users(Request $request)
    {
        $query = User::orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function banUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot ban an admin user.');
        }
        $user->update(['is_banned' => !$user->is_banned]);
        $action = $user->is_banned ? 'banned' : 'unbanned';
        return back()->with('success', "User has been {$action}.");
    }

    public function makeAdmin(User $user)
    {
        $user->update(['is_admin' => !$user->is_admin]);
        $action = $user->is_admin ? 'promoted to admin' : 'demoted from admin';
        return back()->with('success', "User has been {$action}.");
    }

    public function posts(Request $request)
    {
        $query = Post::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('flagged')) {
            $query->where('is_flagged', true);
        }

        $posts = $query->paginate(20);
        return view('admin.posts', compact('posts'));
    }

    public function removePost(Post $post)
    {
        $post->update(['status' => 'removed']);
        return back()->with('success', 'Post has been removed.');
    }

    public function flagPost(Post $post)
    {
        $post->update(['is_flagged' => !$post->is_flagged]);
        $action = $post->is_flagged ? 'flagged' : 'unflagged';
        return back()->with('success', "Post has been {$action}.");
    }

    public function reports(Request $request)
    {
        $query = Report::with(['post', 'user'])->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(20);
        return view('admin.reports', compact('reports'));
    }

    public function reviewReport(Request $request, Report $report)
    {
        $request->validate([
            'status'      => 'required|in:reviewed,dismissed',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $report->update([
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        if ($request->status === 'reviewed') {
            $report->post->update(['is_flagged' => true]);
        }

        return back()->with('success', 'Report has been reviewed.');
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete an admin user.');
        }
        $user->delete();
        return back()->with('success', 'User and all their data has been deleted.');
    }
}