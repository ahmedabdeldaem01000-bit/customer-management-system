<?php

namespace App\Http\Controllers\Site\Home;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $categories = Category::all();
        // One row per article: counting the views table directly repeats the
        // same article once for every view it has.
        $Most_viewed_article = Article::with(['author:id,name,image', 'categories:id,name'])
            ->withAvg('ratings', 'rating')
            ->withCount('views')
            ->where('status', 'published')
            ->orderByDesc('views_count')
            ->limit(2)
            ->get();
        $articles = Article::with(['author:id,name,image', 'categories:id,name'])
            ->withAvg('ratings', 'rating')
            ->latest('created_at')
            ->where('status', 'published')
            ->limit(6)
            ->get();
        $stats = [
            ['value' => Article::where('status', 'published')->count(), 'label' => 'Articles'],
            ['value' => $categories->count(), 'label' => 'Categories'],
            ['value' => \App\Models\User::where('rule_id', 2)->count(), 'label' => 'Authors'],
        ];

        return view('site.home.index', compact('Most_viewed_article', 'categories', 'articles', 'stats'));
    }
}
