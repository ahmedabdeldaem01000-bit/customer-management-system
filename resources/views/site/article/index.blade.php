@extends('site.app')

@section('title', 'Articles')

@push('custom-css')
<link rel="stylesheet" href="{{ asset('site/Style/css/articles.css') }}">
@endpush

@section('content')
@include('site.layout.landing', [
    'title' => 'The Archive',
    'subTitle' => 'Everything we have published, newest first. Filter by topic, search a title, or sort by what readers liked most.',
])

<main class="arc">
    <div class="arc__bar">
        <form class="arc__search" method="GET" action="{{ route('article.index') }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search a title..." aria-label="Search articles">
            @if ($sort !== 'newest')
            <input type="hidden" name="sort" value="{{ $sort }}">
            @endif
            <button type="submit">Search</button>
        </form>

        <form class="arc__sort" method="GET" action="{{ route('article.index') }}">
            @if ($search !== '')
            <input type="hidden" name="search" value="{{ $search }}">
            @endif
            <label for="sort">Sort</label>
            <select id="sort" name="sort" onchange="this.form.submit()">
                <option value="newest" @selected($sort === 'newest')>Newest first</option>
                <option value="oldest" @selected($sort === 'oldest')>Oldest first</option>
                <option value="popular" @selected($sort === 'popular')>Most read</option>
                <option value="rated" @selected($sort === 'rated')>Best rated</option>
            </select>
        </form>
    </div>

    @if ($categories->isNotEmpty())
    <nav class="arc__chips" aria-label="Categories">
        @foreach ($categories as $category)
        <a class="arc__chip" href="{{ route('category.article', $category->id) }}">
            {{ $category->name }}<span>{{ $category->articles_count }}</span>
        </a>
        @endforeach
    </nav>
    @endif

    <div class="arc__head">
        <p class="arc__count">
            @if ($search !== '')
            {{ $articles->total() }} result{{ $articles->total() === 1 ? '' : 's' }} for "{{ $search }}"
            @else
            {{ $articles->total() }} article{{ $articles->total() === 1 ? '' : 's' }}
            @endif
        </p>
        @if ($search !== '')
        <a class="arc__clear" href="{{ route('article.index') }}">Clear search</a>
        @endif
    </div>

    @if ($articles->isEmpty())
    <div class="arc__empty">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H6.5A2.5 2.5 0 0 1 4 18.5z"/>
            <path d="M8 7h7M8 11h7M8 15h4"/>
        </svg>
        <strong>No articles matched.</strong>
        <span>Try a shorter word, or browse a category above.</span>
    </div>
    @else
    <div class="arc__grid">
        @foreach ($articles as $Post)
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
                        @include('site.layout.forms.wishlist', ['Post' => $Post])
                    </div>
                </div>
            </div>
        </article>
        @endforeach
    </div>

    @include('site.layout.pagination.pagination', ['data' => $articles])
    @endif
</main>
@endsection

@push('scripts')
@include('site.layout.message.success')
@endpush
