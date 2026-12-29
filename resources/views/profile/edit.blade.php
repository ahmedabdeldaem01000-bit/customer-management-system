@extends('site.app')

@section('title', 'Profile')

@push('custom-css')
<style>
    /* The site shell turns every main > .row into a column flex container, so the
       profile page lays itself out with its own grid instead of Bootstrap columns. */
    .profile-wrap {
        padding: 2.5rem 0 3rem;
        display: block;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: minmax(0, 320px) minmax(0, 1fr);
        gap: 1.5rem;
        align-items: start;
        width: 100%;
    }

    .profile-card,
    .profile-panel {
        background: #fff;
        border-radius: 14px;
        box-shadow: var(--box-shadow);
        padding: 1.6rem;
        width: 100%;
        min-width: 0;
    }

    .profile-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        margin: 0 auto 1rem;
        border: 3px solid #f1f1f1;
    }

    .profile-card h2 {
        font-size: 1.2rem;
        text-align: center;
        margin-bottom: .25rem;
        color: #232f38;
        line-height: 1.4;
    }

    .profile-role {
        display: block;
        text-align: center;
        font-size: .78rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #dd783f;
        margin-bottom: 1.1rem;
    }

    .profile-meta {
        display: block;
        list-style: none;
        padding: 0;
        margin: 0 0 1rem;
        font-size: .9rem;
        color: var(--light-color);
    }

    .profile-meta li {
        display: flex;
        align-items: center;
        gap: .55rem;
        width: 100%;
        padding: .45rem 0;
        border-bottom: 1px dashed #eee;
        word-break: break-word;
        line-height: 1.5;
    }

    .profile-meta li:last-child {
        border-bottom: none;
    }

    .profile-meta i {
        color: #dd783f;
        width: 16px;
        text-align: center;
        flex: 0 0 16px;
    }

    .profile-desc {
        font-size: .9rem;
        color: var(--light-color);
        margin: 0;
        line-height: 1.6;
    }

    .profile-panel + .profile-panel {
        margin-top: 1.5rem;
    }

    .profile-panel h3 {
        font-size: 1.05rem;
        margin-bottom: .35rem;
        color: #232f38;
    }

    .profile-hint {
        font-size: .85rem;
        color: var(--light-color);
        margin-bottom: 1.2rem;
        line-height: 1.6;
    }

    .profile-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .profile-fields .profile-field--wide {
        grid-column: 1 / -1;
    }

    .profile-panel .form-label {
        display: block;
        font-size: .85rem;
        font-weight: 600;
        color: #444;
        margin-bottom: .3rem;
    }

    .profile-panel .form-control {
        width: 100%;
        border: 1px solid #e3e3e3;
        border-radius: 10px;
        padding: .6rem .85rem;
        font-size: .95rem;
        background: #fff;
    }

    .profile-panel .form-control:focus {
        border-color: #dd783f;
        box-shadow: 0 0 0 .18rem rgba(221, 120, 63, .15);
    }

    .profile-panel .btn-site {
        background: #dd783f;
        color: #fff;
        border-radius: 10px;
        padding: .6rem 1.6rem;
        font-weight: 600;
        border: none;
        margin-top: 1.3rem;
        cursor: pointer;
    }

    .profile-panel .btn-site:hover {
        background: #c9662f;
        color: #fff;
    }

    .profile-panel .btn-danger-soft {
        background: #fdecea;
        color: #b3261e;
        border: 1px solid #f5c6c2;
        border-radius: 10px;
        padding: .58rem 1.2rem;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
    }

    .profile-danger summary {
        cursor: pointer;
        font-weight: 600;
        color: #b3261e;
        font-size: .9rem;
        list-style: none;
    }

    .profile-danger summary::-webkit-details-marker {
        display: none;
    }

    .profile-danger[open] summary {
        margin-bottom: .9rem;
    }

    @media (max-width: 991px) {
        .profile-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .profile-fields {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endpush

@section('content')
@include('site.layout.landing', [
'title' => 'My Profile',
'subTitle' => 'Keep your details and password up to date.',
])

<main class="container col-12 col-lg-10 profile-wrap">
    <div class="profile-grid">
        <aside class="profile-card">
            <img class="profile-avatar" src="{{ FileHelper::userimage($user->image) }}" alt="{{ $user->name }}">
            <h2>{{ $user->name }}</h2>
            <span class="profile-role">{{ $user->rule->name ?? 'user' }}</span>
            <ul class="profile-meta">
                <li><i class="fas fa-envelope"></i> <span>{{ $user->email }}</span></li>
                @if ($user->phone)
                <li><i class="fas fa-phone"></i> <span>{{ $user->phone }}</span></li>
                @endif
                <li><i class="fas fa-calendar"></i> <span>Joined {{ optional($user->created_at)->format('d M Y') }}</span></li>
            </ul>
            @if ($user->description)
            <p class="profile-desc">{{ $user->description }}</p>
            @endif
        </aside>

        <div>
            @if (session('status') === 'profile-updated')
            <div class="alert alert-success">Your profile has been updated.</div>
            @endif
            @if (session('status') === 'password-updated')
            <div class="alert alert-success">Your password has been updated.</div>
            @endif

            <section class="profile-panel">
                <h3>Profile information</h3>
                <p class="profile-hint">Update your account details and photo.</p>

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="profile-fields">
                        <div>
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        </div>
                        <div>
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        </div>
                        <div>
                            <label class="form-label" for="phone">Phone</label>
                            <input class="form-control" id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" required autocomplete="tel">
                        </div>
                        <div>
                            <label class="form-label" for="image">Profile photo</label>
                            <input class="form-control" id="image" name="image" type="file" accept="image/*">
                        </div>
                        <div class="profile-field--wide">
                            <label class="form-label" for="description">Bio</label>
                            <input class="form-control" id="description" name="description" type="text" value="{{ old('description', $user->description) }}" maxlength="255" placeholder="A short line about you">
                        </div>
                    </div>

                    <button class="btn-site" type="submit">Save changes</button>
                </form>
            </section>

            <section class="profile-panel">
                <h3>Password</h3>
                <p class="profile-hint">Use a long password you don't use anywhere else.</p>

                @if ($errors->updatePassword->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->updatePassword->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="profile-fields">
                        <div class="profile-field--wide">
                            <label class="form-label" for="current_password">Current password</label>
                            <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password">
                        </div>
                        <div>
                            <label class="form-label" for="password">New password</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password">
                        </div>
                        <div>
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                        </div>
                    </div>

                    <button class="btn-site" type="submit">Update password</button>
                </form>
            </section>

            <section class="profile-panel">
                <h3>Delete account</h3>
                <p class="profile-hint">Deleting your account removes your posts, comments and saved articles for good.</p>

                @if ($errors->userDeletion->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->userDeletion->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <details class="profile-danger" {{ $errors->userDeletion->isNotEmpty() ? 'open' : '' }}>
                    <summary>I want to delete my account</summary>
                    <form method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')
                        <p class="profile-hint">Type your password to confirm.</p>
                        <div class="profile-fields">
                            <div>
                                <label class="form-label" for="delete_password">Password</label>
                                <input class="form-control" id="delete_password" name="password" type="password" placeholder="Password">
                            </div>
                            <div style="display:flex;align-items:flex-end;">
                                <button class="btn-danger-soft" type="submit">Delete my account</button>
                            </div>
                        </div>
                    </form>
                </details>
            </section>
        </div>
    </div>
</main>
@endsection
