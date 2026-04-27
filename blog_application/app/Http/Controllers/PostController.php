<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // Only logged-in users can create/edit/delete
    public function __construct()
    {
        // $this->middleware('auth')->except(['home', 'index', 'show', 'byTag']);
    }

    // ─── Homepage ─────────────────────────────────────────────────
    public function home()
    {
        $latestPosts = Post::with('tags', 'user')->latest()->take(3)->get();
        $allTags     = Tag::withCount('posts')->get();
        return view('home', compact('latestPosts', 'allTags'));
    }

    // ─── All Posts ────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Post::with('tags', 'user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $posts   = $query->paginate(6);
        $allTags = Tag::withCount('posts')->get();
        return view('posts.index', compact('posts', 'allTags'));
    }

    // ─── Show Single Post ─────────────────────────────────────────
    public function show(Post $post)
    {
        $post->load('tags', 'user');
        $relatedPosts = Post::with('tags')
            ->whereHas('tags', fn($q) => $q->whereIn('tags.id', $post->tags->pluck('id')))
            ->where('id', '!=', $post->id)
            ->take(3)->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    // ─── Create Form ──────────────────────────────────────────────
    public function create()
    {
        $tags = Tag::all();
        return view('posts.create', compact('tags'));
    }

    // ─── Store Post ───────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'excerpt'  => 'nullable|string|max:500',
            'content'  => 'required|string',
            'tags'     => 'nullable|array',
            'new_tags' => 'nullable|string',
        ]);

        $post = Post::create([
            'title'   => $validated['title'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'author'  => Auth::user()->name,   // auto-fill from logged-in user
            'user_id' => Auth::id(),
        ]);

        $tagIds = $this->resolveTagIds($validated);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post published successfully!');
    }

    // ─── Edit Form ────────────────────────────────────────────────
    public function edit(Post $post)
    {
        // Only post owner can edit
        if ($post->user_id && $post->user_id !== Auth::id()) {
            abort(403, 'You are not allowed to edit this post.');
        }

        $tags = Tag::all();
        $post->load('tags');
        return view('posts.edit', compact('post', 'tags'));
    }

    // ─── Update Post ──────────────────────────────────────────────
    public function update(Request $request, Post $post)
    {
        if ($post->user_id && $post->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'excerpt'  => 'nullable|string|max:500',
            'content'  => 'required|string',
            'tags'     => 'nullable|array',
            'new_tags' => 'nullable|string',
        ]);

        $post->update([
            'title'   => $validated['title'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
        ]);

        $tagIds = $this->resolveTagIds($validated);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully!');
    }

    // ─── Delete Post ──────────────────────────────────────────────
    public function destroy(Post $post)
    {
        if ($post->user_id && $post->user_id !== Auth::id()) {
            abort(403);
        }

        $post->tags()->detach();
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }

    // ─── Posts by Tag ─────────────────────────────────────────────
    public function byTag(Tag $tag)
    {
        $posts   = $tag->posts()->with('tags')->latest()->paginate(6);
        $allTags = Tag::withCount('posts')->get();
        return view('posts.by-tag', compact('posts', 'tag', 'allTags'));
    }

    // ─── Helper: Resolve tag IDs ──────────────────────────────────
    private function resolveTagIds(array $validated): array
    {
        $tagIds = $validated['tags'] ?? [];

        if (!empty($validated['new_tags'])) {
            foreach (array_map('trim', explode(',', $validated['new_tags'])) as $tagName) {
                if (!empty($tagName)) {
                    $tag      = Tag::firstOrCreate(
                        ['slug' => Str::slug($tagName)],
                        ['name' => $tagName]
                    );
                    $tagIds[] = $tag->id;
                }
            }
        }

        return $tagIds;
    }
}