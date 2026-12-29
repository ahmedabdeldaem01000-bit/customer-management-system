@extends('Admin.app')

@section('title' , 'Dashboard')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="dash-hero">
            <div>
                <span class="dash-hero__eyebrow">Dashboard</span>
                <h2>Welcome back, {{ Auth::user()->name }}</h2>
                <p>{{ now()->format('l, d M Y') }} · {{ $articles }} articles, {{ $authors }} authors and {{ $messages }} messages so far.</p>
            </div>
            <div class="dash-hero__actions">
                <a href="{{ route('Admin.article.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New article</a>
                <a href="{{ route('Admin.category.create') }}" class="btn btn-outline-light">New category</a>
                <a href="{{ route('home') }}" class="btn btn-outline-light">View site</a>
            </div>
        </div>

        <div class="row">
            <div class="col-6 col-lg-3 mb-3">
                <div class="stat-card stat-card--green">
                    <div class="stat-card__icon"><i class="fas fa-newspaper"></i></div>
                    <span class="stat-card__label">Articles</span>
                    <span class="stat-card__value" data-count="{{ $articles }}">0</span>
                    <a href="{{ route('Admin.article.index') }}" class="stat-card__foot">All articles <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-3 mb-3">
                <div class="stat-card stat-card--blue">
                    <div class="stat-card__icon"><i class="fas fa-feather"></i></div>
                    <span class="stat-card__label">Authors</span>
                    <span class="stat-card__value" data-count="{{ $authors }}">0</span>
                    <a href="{{ route('Admin.author.index') }}" class="stat-card__foot">All authors <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-3 mb-3">
                <div class="stat-card stat-card--amber">
                    <div class="stat-card__icon"><i class="fas fa-users"></i></div>
                    <span class="stat-card__label">Users</span>
                    <span class="stat-card__value" data-count="{{ $users }}">0</span>
                    <a href="{{ route('Admin.user.index') }}" class="stat-card__foot">All users <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-3 mb-3">
                <div class="stat-card stat-card--rose">
                    <div class="stat-card__icon"><i class="far fa-envelope"></i></div>
                    <span class="stat-card__label">Messages</span>
                    <span class="stat-card__value" data-count="{{ $messages }}">0</span>
                    <a href="{{ route('Admin.contact') }}" class="stat-card__foot">Inbox <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">New Articles</h3>
                        <div class="card-tools">
                            <a href="{{ route('Admin.article.index') }}" class="btn btn-primary btn-sm">All Articles</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table id="example1" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($articles_new as $article)
                                <tr>
                                    <td data-label="#">{{ $loop->iteration }}</td>
                                    <td data-label="Title">
                                        {{ $article->title }}
                                        <span class="dash-tags">
                                            @foreach ($article->categories as $category)
                                            <a href="{{route('Admin.category.show', $category->id)}}">{{ $category->name }}</a>
                                            @endforeach
                                        </span>
                                    </td>
                                    <td data-label="Author"><a href="{{route('Admin.author.show', $article->author->id)}}">{{ $article->author->name }}</a></td>
                                    <td data-label="Status">{!! $article->status() !!}</td>
                                    <td data-label="Action">
                                        @include('Admin.layout.actions.show' , ['route' => 'Admin.article.show' , 'id' => $article->id])
                                        @include('Admin.layout.actions.edit' , ['route' => 'Admin.article.edit' , 'id' => $article->id])
                                        @include('Admin.layout.actions.delete' , ['route' => 'Admin.article.destroy' , 'id' => $article->id])
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Latest Messages</h3>
                        <div class="card-tools">
                            <a href="{{ route('Admin.contact') }}" class="btn btn-outline-secondary btn-sm">Inbox</a>
                        </div>
                    </div>
                    <div class="card-body py-2">
                        @if ($latest_messages->isEmpty())
                        <p class="text-muted mb-0 small">No messages yet.</p>
                        @else
                        <ul class="dash-list">
                            @foreach ($latest_messages as $message)
                            <li>
                                <span class="dash-list__avatar d-flex align-items-center justify-content-center">
                                    <i class="far fa-envelope text-muted"></i>
                                </span>
                                <span class="dash-list__body">
                                    <span class="dash-list__title">{{ $message->name }}</span>
                                    <span class="dash-list__meta">{{ Str::limit($message->subject, 34) }}</span>
                                </span>
                                <span class="dash-count">{{ optional($message->created_at)->format('d M') }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Authors</h3>
                        <div class="card-tools">
                            <a href="{{ route('Admin.author.index') }}" class="btn btn-outline-secondary btn-sm">All</a>
                        </div>
                    </div>
                    <div class="card-body py-2">
                        <ul class="dash-list">
                            @foreach ($top_authors as $author)
                            <li>
                                <img class="dash-list__avatar" src="{{ FileHelper::userimage($author->image) }}" alt="{{ $author->name }}">
                                <span class="dash-list__body">
                                    <span class="dash-list__title">{{ $author->name }}</span>
                                    <span class="dash-list__meta">{{ $author->email }}</span>
                                </span>
                                <span class="dash-count">{{ $author->articles_count }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Popular Articles</h3>
                        <div class="card-tools">
                            <a href="{{ route('Admin.article.index') }}" class="btn btn-primary btn-sm">All Articles</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table id="example2" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($articles_popular as $article)
                                <tr>
                                    <td data-label="#">{{ $loop->iteration }}</td>
                                    <td data-label="Title">
                                        {{ $article->title }}
                                        <span class="dash-tags">
                                            @foreach ($article->categories as $category)
                                            <a href="{{route('Admin.category.show', $category->id)}}">{{ $category->name }}</a>
                                            @endforeach
                                        </span>
                                    </td>
                                    <td data-label="Author"><a href="{{route('Admin.author.show', $article->author->id)}}">{{ $article->author->name }}</a></td>
                                    <td data-label="Status">{!! $article->status() !!}</td>
                                    <td data-label="Action">
                                        @include('Admin.layout.actions.show' , ['route' => 'Admin.article.show' , 'id' => $article->id])
                                        @include('Admin.layout.actions.edit' , ['route' => 'Admin.article.edit' , 'id' => $article->id])
                                        @include('Admin.layout.actions.delete' , ['route' => 'Admin.article.destroy' , 'id' => $article->id])
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
