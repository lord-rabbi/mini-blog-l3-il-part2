<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    /* Route : GET /dashboard — nom : dashboard.index */
    public function index()
    {
        $totalPosts = Post::count();
        $totalComments = Comment::count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        
        $recentPosts = Post::with(['category', 'user'])->limit(7)->orderByDesc('id')->get();
        
        return view('dashboard.index', compact('totalPosts', 'totalComments', 'totalUsers', 'totalCategories', 'recentPosts'));
    }

    /* Route : GET /dashboard/articles — nom : dashboard.articles */
    public function articles()
    {
        $articles = Post::with(['category', 'user'])->limit(10)->orderByDesc('id')->get();
        $categories = Category::all();
        $users = User::all();
    
        return view('dashboard.articles', compact('articles', 'categories', 'users'));
    }    

    /* Route : GET /dashboard/categories — nom : dashboard.categories */
    public function categories()
    {
        $categories = Category::withCount('posts')->get();
        return view('dashboard.categories', compact('categories'));
    }

    public function users()
    {
        $users = User::all();
        return view('dashboard.users', compact('users'));
    }

    /* Route : GET /dashboard/commentaires — nom : dashboard.comments */
    public function comments()
    {
        $comments = Comment::with(['user', 'post'])->get();
        $totalComments = $comments->count();
        $approvedCount = $comments->where('status', 'approved')->count();
        $pendingCount = $comments->where('status', 'pending')->count();
        $spamCount = $comments->where('status', 'spam')->count();
    
        $articlesWithComments = Post::has('comments')->get();
    
        return view('dashboard.comments', compact('comments', 'totalComments', 'approvedCount', 'pendingCount', 'spamCount', 'articlesWithComments'));
    }

    /* Route : GET /dashboard/reglages — nom : dashboard.settings */
    public function settings()
    {
        return view('dashboard.settings');
    }
}