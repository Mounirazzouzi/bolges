<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
{
    $search = request()->query('search');
    $allowedSorts = ['id', 'name']; 

    $sortBy = in_array($request->sort_by, $allowedSorts)
        ? $request->sort_by
        : 'id';

    $order = $request->order === 'desc' ? 'desc' : 'asc';

    $posts = Post::where('status', 'published')
        ->when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%");
        })
        ->with(['user', 'categories', 'tags'])
        ->withCount([
            'comments' => function ($q) {
                $q->where('status', 'approved');
            }
        ])
        ->orderBy('published_at', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('posts.index', compact('posts', 'search'));
}

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'user',
                'categories',
                'tags',
                'comments' => function ($q) {
                    $q->where('status', 'approved')->with('replies');
                }
            ])
            ->firstOrFail();

        $post->increment('views_count');

        return view('posts.show', compact('post'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:posts|max:255',
            'content' => 'required|min:500',
            'excerpt' => 'nullable|max:300',
            'categories' => 'required|array|min:1',
            'tags' => 'required|array|min:2',
            'featured_image' => 'nullable|image'
        ]);

        $post = Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'user_id' => auth()->id(),
            'status' => 'published',
            'published_at' => now()
        ]);

        $post->categories()->attach($request->categories);
        $post->tags()->attach($request->tags);

        return redirect()->route('posts.show', $post->slug)
            ->with('success', 'Post created successfully');
    }

    public function edit($id)
    {
        $post = Post::with(['categories', 'tags'])->findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();

        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255|unique:posts,title,' . $id,
            'content' => 'required|min:500',
            'excerpt' => 'nullable|max:300',
            'categories' => 'required|array|min:1',
            'tags' => 'required|array|min:2',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'excerpt' => $request->excerpt,
        ]);

        $post->categories()->sync($request->categories);
        $post->tags()->sync($request->tags);

        return redirect()->route('posts.show', $post->slug)
            ->with('success', 'Post updated');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted');
    }
}