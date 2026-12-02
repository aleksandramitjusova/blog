<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index() {
        $posts = Post::with('images', 'user', 'tags', 'category', 'likedUsers')->withCount('comments', 'likes')->latest()->paginate(16);
        if(!request()->is('api/*') && !request()->expectsJson()){
            return view('welcome', compact('posts'));
        }
        return $posts->through(function ($post) {
            return [ 'id' => $post->id, 'title' => $post->title, 'body' => $post->body, 'snippet' => $post->snippet, 'author' => $post->user->name, 'category' => $post->category?->name, 'likes_count' => $post->likes_count, 'comments_count' => $post->comments_count ];
        });
    }

    public function user(User $user) {
        $posts = $user->posts()->with('images', 'user', 'tags', 'category', 'likedUsers')->withCount('comments', 'likes')->latest()->simplePaginate(16);
        return view('welcome', compact('posts', 'user'));
    }

    public function post(Post $post) {
        $post->load('images', 'user', 'tags', 'category', 'likedUsers', 'comments.user')->loadCount('comments', 'likes');
        return view('post', compact('post'));
    }

    public function follow(User $user) {
        abort_if(Auth::id() === $user->id, 403);
        if($user->authHasFollowed) {
            $user->followers()->detach(Auth::user());
        } else {
            $user->followers()->syncWithoutDetaching([Auth::id()]);
        }
        return redirect()->back();
    }

    public function like(Post $post) {
        if($post->authHasLiked) {
           $like = $post->likes()->where('user_id', Auth::user()->id)->first();
           $like?->delete();
        } else {
            $post->likes()->firstOrCreate(['user_id' => Auth::id()]);
        }
        return redirect()->back();
    }
    public function category(Category $category) {
        $posts = $category->posts()->with('images', 'user', 'tags', 'category', 'likedUsers')->withCount('comments', 'likes')->latest()->paginate(16);
        return view('welcome', compact('posts', 'category'));
    }

    public function feed() {
        $posts = Auth::user()->feed()->with('images', 'user', 'tags', 'category', 'likedUsers')->withCount('comments', 'likes')->latest()->simplePaginate(16);
        return view('welcome', compact('posts'));
    }
}
