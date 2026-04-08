<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function profile($username)
    {
        $user = User::where('username', $username)->firstOrFail();

        $posts = $user->posts()
            ->where('status', 'published')
            ->paginate(10);

        $comments = $user->comments()
            ->where('status', 'approved')
            ->get();

        return view('users.profile', compact('user', 'posts', 'comments'));
    }
}