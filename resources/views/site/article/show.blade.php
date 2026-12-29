@extends('site.app')

@section('title', $article->title)

@push('custom-css')
<link rel="stylesheet" href="{{ asset('site/Style/css/articles.css') }}">
<link rel="stylesheet" href="{{ asset('site/Style/css/article.css') }}">
@endpush

@section('content')
@php
    $plain = trim(strip_tags($article->content));
    $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', $plain))));
    $wordCount = count(preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY));
    $readMinutes = max(1, (int) ceil($wordCount / 200));

    // The demo articles are written in Arabic; setting the direction from the
    // text keeps the punctuation and the lists on the right side.
    $arabicLetters = preg_match_all('/\p{Arabic}/u', $plain);
    $latinLetters = preg_match_all('/[A-Za-z]/', $plain);
    $isRtl = $arabicLetters > $latinLetters;

    $likeCount = $article->likes->where('type', 'like')->count();
    $dislikeCount = $article->likes->where('type', 'dislike')->count();
    $myReaction = $myLike?->type;
    $average = round($article->averageRating(), 1);

    $shareUrl = urlencode(request()->fullUrl());
    $shareText = urlencode($article->title);
@endphp

<main class="art">
    {{-- Cover header: the photo carries the page, the scrim keeps the text readable. --}}
    <section class="art-hero">
        <img class="art-hero__img" src="{{ FileHelper::articleimage($article->image) }}" alt="{{ $article->title }}">
        <span class="art-hero__scrim" aria-hidden="true"></span>

        {{-- Arabic articles read right to left, so the breadcrumb, the chips
             and the byline all start from the right edge. --}}
        <div class="art-hero__inner" @if ($isRtl) dir="rtl" lang="ar" @endif>
            <nav class="art-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('article.index') }}">Articles</a>
                @if ($article->categories->isNotEmpty())
                <span aria-hidden="true">/</span>
                <a href="{{ route('category.article', $article->categories->first()->id) }}">{{ $article->categories->first()->name }}</a>
                @endif
            </nav>

            @if ($article->categories->isNotEmpty())
            <div class="art-hero__tags">
                @foreach ($article->categories as $category)
                <a class="art-chip" href="{{ route('category.article', $category->id) }}">{{ $category->name }}</a>
                @endforeach
            </div>
            @endif

            <h1 class="art-hero__title" @if ($isRtl) dir="rtl" lang="ar" @endif>{{ $article->title }}</h1>

            <div class="art-hero__meta">
                <img class="art-hero__avatar" src="{{ FileHelper::authorimage($article->author->image) }}" alt="{{ $article->author->name }}">
                <span class="art-hero__author">{{ $article->author->name }}</span>
                <span class="art-dot" aria-hidden="true"></span>
                <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('M j, Y') }}</time>
                <span class="art-dot" aria-hidden="true"></span>
                <span>{{ $readMinutes }} min read</span>
                <span class="art-dot" aria-hidden="true"></span>
                <span>{{ number_format($article->views_count) }} views</span>
            </div>
        </div>
    </section>

    {{-- Reading progress, filled by the small script at the bottom. --}}
    <div class="art-progress" aria-hidden="true"><span id="art-progress-bar"></span></div>

    <div class="art-wrap">
        <div class="art-grid">
            <div class="art-main">
                <div class="art-body" @if ($isRtl) dir="rtl" lang="ar" @endif>
                    @foreach ($paragraphs as $paragraph)
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>

                {{-- End of the article: what the reader can do about it. --}}
                <div class="art-actions">
                    <div class="art-actions__group">
                        <form class="art-act-form" action="{{ route('articles.toggle-like', $article->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="like">
                            <button class="art-act {{ $myReaction === 'like' ? 'is-on' : '' }}" type="submit" aria-label="Like this article">
                                <i class="fas fa-thumbs-up" aria-hidden="true"></i><span>{{ $likeCount }}</span>
                            </button>
                        </form>

                        <form class="art-act-form" action="{{ route('articles.toggle-like', $article->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="dislike">
                            <button class="art-act {{ $myReaction === 'dislike' ? 'is-on' : '' }}" type="submit" aria-label="Dislike this article">
                                <i class="fas fa-thumbs-down" aria-hidden="true"></i><span>{{ $dislikeCount }}</span>
                            </button>
                        </form>

                        @auth
                        @if ($myWishlist)
                        <form class="art-act-form" action="{{ route('wishlist.destroy', $myWishlist->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="art-act is-on" type="submit" aria-label="Remove from reading list">
                                <i class="fa-solid fa-bookmark" aria-hidden="true"></i><span>Saved</span>
                            </button>
                        </form>
                        @else
                        <form class="art-act-form" action="{{ route('wishlist.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="article_id" value="{{ $article->id }}">
                            <button class="art-act" type="submit" aria-label="Save to reading list">
                                <i class="fa-regular fa-bookmark" aria-hidden="true"></i><span>Save</span>
                            </button>
                        </form>
                        @endif
                        @else
                        <a class="art-act" href="{{ route('login.index') }}" title="Sign in to save this article">
                            <i class="fa-regular fa-bookmark" aria-hidden="true"></i><span>Save</span>
                        </a>
                        @endauth

                        <a class="art-act" href="#comments">
                            <i class="fa-regular fa-comment" aria-hidden="true"></i><span>{{ $article->comments_count }}</span>
                        </a>
                    </div>

                    <div class="art-actions__group art-actions__group--end">
                        <span class="art-actions__share-label">Share</span>
                        <a class="art-icon" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" aria-label="Share on X">
                            <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                        </a>
                        <a class="art-icon" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook">
                            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a class="art-icon" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                            <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                        <a class="art-icon" href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        </a>
                        <button class="art-icon art-icon--copy" type="button" data-copy="{{ request()->fullUrl() }}" aria-label="Copy the link">
                            <i class="fa-solid fa-link" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                {{-- Rating: the same POST the site always used, in a quieter shape. --}}
                <div class="art-rate-card">
                    <div class="art-rate-card__score">
                        <strong>{{ number_format($average, 1) }}</strong>
                        <div class="art-rate-card__stars" aria-hidden="true">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= floor($average))
                                <i class="fa fa-star is-on"></i>
                                @elseif ($i - $average < 1)
                                <i class="fa fa-star-half-alt is-on"></i>
                                @else
                                <i class="fa fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span>{{ $article->ratings_count }} {{ \Illuminate\Support\Str::plural('rating', $article->ratings_count) }}</span>
                    </div>

                    @auth
                    <form class="art-rate" action="{{ route('articles.rate', $article->id) }}" method="POST">
                        @csrf
                        <span class="art-rate__label">Your rating</span>
                        <div class="art-rate__stars">
                            @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" name="rating" id="star-{{ $i }}" value="{{ $i }}" @checked($userRating && $userRating->rating == $i)>
                            <label for="star-{{ $i }}" class="{{ $userRating && $userRating->rating >= $i ? 'is-on' : '' }}" title="{{ $i }} of 5">
                                <i class="fa fa-star" aria-hidden="true"></i><span class="sr-only">{{ $i }} of 5</span>
                            </label>
                            @endfor
                        </div>
                        <button class="art-rate__submit" type="submit">Send</button>
                    </form>
                    @else
                    <p class="art-rate__guest">
                        <a href="{{ route('login.index') }}">Sign in</a> to rate this article.
                    </p>
                    @endauth
                </div>

                {{-- Comments --}}
                <section class="art-comments" id="comments">
                    <div class="art-comments__head">
                        <h2>Comments</h2>
                        <span class="art-comments__count">{{ $article->comments_count }}</span>
                    </div>

                    @if ($article->comments->isEmpty())
                    <p class="art-comments__empty">No comments yet. Be the first to say something useful.</p>
                    @else
                    <ul class="art-comment-list">
                        @foreach ($article->comments as $comment)
                        <li class="art-comment" @if ($isRtl) dir="rtl" lang="ar" @endif>
                            <span class="art-comment__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($comment->user->name ?? '?', 0, 1)) }}</span>
                            <div class="art-comment__body">
                                <div class="art-comment__top">
                                    <strong>{{ $comment->user->name ?? 'Reader' }}</strong>
                                    <time datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->format('M j, Y') }}</time>
                                </div>
                                <p>{{ $comment->content }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    @auth
                    <form class="art-comment-form" id="comment-form" action="{{ route('comment.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="article_id" value="{{ $article->id }}">
                        <label for="content">Add a comment</label>
                        <textarea name="content" id="content" rows="4" class="form-control @error('content') is-invalid @enderror" placeholder="What did you take from this?">{{ old('content') }}</textarea>
                        @include('site.layout.message.error', ['name' => 'content'])
                        <button class="art-comment-form__submit" type="submit">Post comment</button>
                    </form>
                    @else
                    <div class="art-cta">
                        <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                        <div>
                            <strong>Sign in to join the conversation</strong>
                            <p>Commenting, rating and saving articles need a free account.</p>
                        </div>
                        <a class="art-cta__btn" href="{{ route('login.index') }}">Sign in</a>
                    </div>
                    @endauth
                </section>
            </div>

            <aside class="art-side">
                <div class="art-card art-author">
                    <p class="art-card__kicker">Written by</p>
                    <img class="art-author__avatar" src="{{ FileHelper::authorimage($article->author->image) }}" alt="{{ $article->author->name }}">
                    <h3 class="art-author__name">{{ $article->author->name }}</h3>
                    <p class="art-author__bio">{{ $article->author->description ?: 'Writes for this publication.' }}</p>
                    <ul class="art-author__stats">
                        <li><strong>{{ $authorPosts }}</strong><span>{{ \Illuminate\Support\Str::plural('article', $authorPosts) }}</span></li>
                        <li><strong>{{ $readMinutes }}</strong><span>min read</span></li>
                    </ul>
                    <a class="art-author__link" href="{{ route('article.index') }}">Read the archive <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>

                <div class="art-card art-share">
                    <p class="art-card__kicker">Share this article</p>
                    <div class="art-share__row">
                        <a class="art-icon art-icon--wide" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener">
                            <i class="fa-brands fa-x-twitter" aria-hidden="true"></i> X
                        </a>
                        <a class="art-icon art-icon--wide" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener">
                            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i> Facebook
                        </a>
                        <a class="art-icon art-icon--wide" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener">
                            <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i> LinkedIn
                        </a>
                        <a class="art-icon art-icon--wide" href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                        </a>
                        <button class="art-icon art-icon--wide art-icon--copy" type="button" data-copy="{{ request()->fullUrl() }}">
                            <i class="fa-solid fa-link" aria-hidden="true"></i> Copy link
                        </button>
                    </div>
                </div>

                @if ($article->categories->isNotEmpty())
                <div class="art-card art-topics">
                    <p class="art-card__kicker">Topics</p>
                    <div class="art-topics__chips">
                        @foreach ($article->categories as $category)
                        <a class="arc__chip" href="{{ route('category.article', $category->id) }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </div>
                @endif
            </aside>
        </div>

        @if ($related->isNotEmpty())
        <section class="art-related">
            <div class="art-related__head">
                <h2>More like this</h2>
                <a href="{{ route('article.index') }}">All articles <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="arc__grid">
                @foreach ($related as $Post)
                <article class="acard">
                    <a class="acard__media" href="{{ route('article.show', $Post->id) }}">
                        <img src="{{ FileHelper::articleimage($Post->image) }}" alt="{{ $Post->title }}" loading="lazy">
                        @if ($Post->categories->isNotEmpty())
                        <span class="acard__tag">{{ $Post->categories->first()->name }}</span>
                        @endif
                    </a>
                    <div class="acard__body">
                        <a class="acard__title" href="{{ route('article.show', $Post->id) }}">{{ $Post->title }}</a>
                        <div class="acard__meta">
                            <img class="acard__avatar" src="{{ FileHelper::authorimage($Post->author->image) }}" alt="{{ $Post->author->name }}" loading="lazy">
                            <span>{{ $Post->author->name }}</span>
                            <span class="acard__dot">·</span>
                            <span>{{ $Post->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="acard__foot">
                            @include('site.layout.Rating.rating', ['article' => $Post])
                            <div class="acard__stats">
                                <span title="Comments">{{ $Post->comments_count }} comments</span>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</main>
@endsection

@push('scripts')
@include('site.layout.message.success')
<script>
    (function () {
        // Reading progress: how far the article column has been read.
        var bar = document.getElementById('art-progress-bar');

        if (bar) {
            var update = function () {
                var height = document.documentElement.scrollHeight - window.innerHeight;
                var ratio = height > 0 ? window.scrollY / height : 0;
                bar.style.width = Math.max(0, Math.min(1, ratio)) * 100 + '%';
            };

            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();
        }

        // Copy link buttons.
        document.querySelectorAll('[data-copy]').forEach(function (button) {
            button.addEventListener('click', function () {
                var text = button.getAttribute('data-copy') || window.location.href;
                var done = function () {
                    var label = button.querySelector('span') || button;
                    var previous = label.textContent;
                    if (button.classList.contains('art-icon--wide')) {
                        label.textContent = ' Link copied';
                    } else {
                        button.classList.add('is-on');
                    }
                    window.setTimeout(function () {
                        if (button.classList.contains('art-icon--wide')) {
                            label.textContent = previous;
                        } else {
                            button.classList.remove('is-on');
                        }
                    }, 1800);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(done).catch(function () {});
                }
            });
        });
    })();
</script>
@endpush
