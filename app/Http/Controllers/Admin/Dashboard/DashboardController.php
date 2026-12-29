<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Contact;
use App\Models\Article;
use App\Models\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request to display dashboard statistics.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function __invoke(Request $request)
    {
        // Every account, so the card matches the Authors card instead of counting
        // only the "user" rule.
        $users = User::count();
        $messages = Contact::count();
        $articles = Article::count();
        $authors = User::where('rule_id', 2)->count();
        $articles_new = Article::with(['author:id,name', 'categories:id,name'])
            ->latest('created_at')->limit(5)->get();
        // Order articles by how many views they have instead of taking the
        // first five view rows, which repeated the same article.
        $articles_popular = Article::with(['author:id,name', 'categories:id,name'])
            ->withCount('views')
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();
        // Side column of the dashboard: the newest messages and the authors
        // with the most articles, both straight from the database.
        $latest_messages = Contact::latest()->limit(4)->get();
        $top_authors = User::where('rule_id', 2)
            ->withCount('articles')
            ->orderByDesc('articles_count')
            ->limit(4)
            ->get();
        return view('Admin.Dashboard.index', compact(
            'users',
            'messages',
            'articles',
            'authors',
            'articles_new',
            'articles_popular',
            'latest_messages',
            'top_authors'
        ));
    }
}
