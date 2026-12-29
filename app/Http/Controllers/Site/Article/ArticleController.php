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

        // One query per relation for the whole page: the header, the action
        // bar, the comments and the author card all read from these.
        $article->load([
            'author' => fn ($query) => $query->select('id', 'name', 'image', 'description')->withCount([
                'articles as published_articles_count' => fn ($posts) => $posts->where('status', 'published'),
            ]),
            'categories:id,name',
            'comments.user:id,name',
            'likes:id,article_id,user_id,type',
            'ratings:id,article_id,user_id,rating',
        ]);
        $article->loadCount('views');

        // Counts and the average come from the rows already loaded, and the
        // attributes are set so the shared partials read them without a query.
        $article->setAttribute('comments_count', $article->comments->count());
        $article->setAttribute('ratings_count', $article->ratings->count());
        $article->setAttribute('ratings_avg_rating', (float) ($article->ratings->avg('rating') ?? 0));

        $userRating = Auth::check() ? $article->ratings->firstWhere('user_id', auth()->id()) : null;

        if (Auth::check()) {
            $hasViewed = $article->views()->where('user_id', auth()->id())->exists();
            if (! $hasViewed) {
                $article->views()->create([
                    'user_id' => auth()->id(),
                ]);
            }
        }

        // The signed in reader's own state, so the buttons render once.
        $myLike = null;
        $myWishlist = null;
        if (Auth::check()) {
            $myLike = $article->likes->firstWhere('user_id', auth()->id());
            $myWishlist = $article->wishlists()->where('user_id', auth()->id())->first();
        }

        $authorPosts = (int) ($article->author->published_articles_count ?? 0);

        // Related: the newest articles that share a topic with this one, then
        // the newest of anything else, so the strip is never half empty.
        $topicIds = $article->categories->pluck('id')->map(fn ($id) => (int) $id)->all();
        $related = Article::query()
            ->with(['author:id,name,image', 'categories:id,name'])
            ->withAvg('ratings', 'rating')
            ->withCount(['comments', 'likes'])
            ->where('status', 'published')
            ->whereKeyNot($article->getKey())
            ->when(! empty($topicIds), function ($query) use ($topicIds) {
                $query->orderByRaw(
                    '(SELECT COUNT(*) FROM article_category
                        WHERE article_category.article_id = articles.id
                        AND article_category.category_id IN (' . implode(',', $topicIds) . ')) DESC'
                );
            })
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('site.article.show', compact('article', 'userRating', 'myLike', 'myWishlist', 'authorPosts', 'related'));
    }
}
