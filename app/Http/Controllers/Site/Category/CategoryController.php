<?php

namespace App\Http\Controllers\Site\Category;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(6);
        return view('site.categories.index', compact('categories'));
    }

    public function article(Category $category)
    {
 
     $articles = $category->articles()
            ->with(['author:id,name,image', 'categories:id,name'])
            ->withAvg('ratings', 'rating')
            ->withCount(['comments', 'likes'])
            ->latest('created_at')
            ->paginate(10)
            ->appends(request()->all());

        // The archive view is shared, so it gets the same data the article
        // list passes: no filters here, just the category chips.
        $search = '';
        $sort = 'newest';
        $categories = Category::withCount('articles')->orderByDesc('articles_count')->get();

        return view('site.article.index', compact('articles', 'categories', 'search', 'sort', 'category'));
    }
}
