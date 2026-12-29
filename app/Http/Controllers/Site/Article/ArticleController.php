<?php

namespace App\Http\Controllers\Site\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $search = is_array($search) ? '' : trim((string) $search);
        $sort = (string) $request->input('sort', 'newest');

        $articles = Article::with(['author:id,name,image', 'categories:id,name'])
            ->withAvg('ratings', 'rating')
            ->withCount(['comments', 'likes'])
            ->where('status', 'published')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->when($sort === 'oldest', fn ($query) => $query->oldest('created_at'))
            ->when($sort === 'popular', fn ($query) => $query->withCount('views')->orderByDesc('views_count'))
            ->when($sort === 'rated', fn ($query) => $query->orderByDesc('ratings_avg_rating'))
            ->when(! in_array($sort, ['oldest', 'popular', 'rated'], true), fn ($query) => $query->latest('created_at'))
            ->paginate(9)
            ->appends($request->all());

        $categories = Category::withCount('articles')->orderByDesc('articles_count')->get();

        return view('site.article.index', compact('articles', 'categories', 'search', 'sort'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        // Anyone may read a published article. Drafts stay visible to their
        // author, admins and managers only.
        $staff = Auth::check() && (auth()->id() === $article->author_id || in_array(auth()->user()->rule_id, [3, 4]));
        abort_if($article->status != 'published' && ! $staff, 404);

        $article->load(['author:id,name,image,description', 'categories:id,name', 'comments.user:id,name']);

        $userRating = $article->ratings()->where('user_id', auth()->id())->first();
        if (Auth::check()) {
            $hasViewed = $article->views()->where('user_id', auth()->id())->exists();
            if (!$hasViewed) {
                $article->views()->create([
                    'user_id' => auth()->id(),
                ]);
            }
        }
        return view('site.article.show', compact('article', 'userRating'));
    }
}
