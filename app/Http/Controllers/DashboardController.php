<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $postsByStatus = Post::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get();

        $usersByRole = User::selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->get();

        $latestPosts = Post::latest()->limit(5)->get();

        $pendingComments = Comment::where('status', 'pending')->latest()->get();

        $topAuthors = User::withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(5)
            ->get();

        $popularPosts = Post::orderByDesc('views_count')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'postsByStatus',
            'usersByRole',
            'latestPosts',
            'pendingComments',
            'topAuthors',
            'popularPosts'
        ));
    }
}