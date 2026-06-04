<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;

class MainController extends Controller
{
    /** Route : GET / — nom : home — Vue : public/index.blade.php */
    public function index()
    {
        $featuredPosts = Post::with(['category', 'user', 'comments'])->limit(3)->orderByDesc('id')->get();
        $categories = Category::limit(5)->get();
        $totalPosts = Post::count();
        $totalCategories = Category::count();
        $totalComments = Comment::count();
        
        return view('public.index', compact('featuredPosts', 'categories', 'totalPosts', 'totalCategories', 'totalComments'));
    }

    /** Route : GET /articles — nom : articles.index */
    public function articles()
    {
        $articles = Post::with(['category', 'user', 'comments'])->limit(10)->orderByDesc('id')->get();
        $totalPosts = Post::count();
        $totalCategories = Category::count();
        $categories = Category::withCount('posts')->get();
    
        return view('public.articles', compact('articles', 'totalPosts', 'totalCategories', 'categories'));
    }

    /**
     * Route : GET /articles/{slug} — nom : articles.show
     */
    public function article(string $slug)
    {
       
        return view('public.article', compact('slug'));
    }

    /** Route : GET /categories — nom : categories.index */
    public function categories()
    {
        $categories = Category::withCount('posts')->get();
        return view('public.categories', compact('categories'));
    }

    /** Route : GET /about — nom : about */
    public function about()
    {
        $totalPosts = Post::count();
        $totalCategories = Category::count();
        $totalComments = Comment::count();
        $totalUsers = User::count();
        $users = User::withCount('posts')->get();
    
        return view('public.about', compact('totalPosts', 'totalCategories', 'totalComments', 'totalUsers', 'users'));
    }
}