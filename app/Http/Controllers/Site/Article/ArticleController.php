<?php

namespace App\Http\Controllers\Site\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $articles = Article::latest('updated_at')
            ->where('status', 'published')
            ->when($request->input('search'), function ($query, $search) {
                $search = is_array($search) ? '' : (string) $search;
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->paginate(9)
            ->appends($request->all());
        return view('site.article.index', compact('articles'));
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
