<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;


class PostController extends Controller
{

public function showHomepage(ViewFactory $view_factory): View
{
    try {
        $latest_posts = Post::latest()->paginate(6);
        $liked_posts  = Post::withCount('likedUsers')
            ->orderBy('liked_users_count', 'desc')
            ->take(3)
            ->get();
    } catch (QueryException $e) {
        // DB indisponível → fallback seguro
        $latest_posts = collect();
        $liked_posts  = collect();
    }

    return $view_factory->make('post.index', [
        'posts'      => $latest_posts,
        'likedPosts' => $liked_posts,
    ]);
}

    public function show(Post $post, Request $request, ViewFactory $view_factory)
    {
        $date = Carbon::parse($post->created_at);
        $tags = $post->tags;

        // TODO Add
        $relatedPosts = collect();

        return $view_factory->make('post.show', ['post' => $post, 'relatedPosts' => $relatedPosts, 'date' => $date, 'tags' => $tags]);
    }

    public function byCategory(Category $category, ViewFactory $view_factory)
    {
        $posts = $category->posts()
            ->whereDate('published_at', '<=', Carbon::now())
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return $view_factory->make('post.index', ['posts' => $posts, 'category' => $category]);
    }

    public function search(Request $request, ViewFactory $view_factory)
    {
        $q = $request->get('q');

        $posts = Post::query()
            ->whereDate('published_at', '<=', Carbon::now())
            ->orderBy('published_at', 'desc')
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            })
            ->paginate(10);

        return $view_factory->make('post.search', ['posts' => $posts]);
    }
}
