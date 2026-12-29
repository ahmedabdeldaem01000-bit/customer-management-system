<x-guest-layout>
    <div class="auth-card">
        <div class="auth-head">
            <h2>Welcome back</h2>
            <p>Sign in to manage articles, categories and comments.</p>
        </div>

        @if (session('status'))
        <div class="a-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
        <div class="a-alert a-alert--error">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="a-field">
                <label class="a-label" for="email">Email</label>
                <input class="a-input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
                @error('email')
                <span class="a-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="a-field">
                <label class="a-label" for="password">Password</label>
                <input class="a-input" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Your password">
                @error('password')
                <span class="a-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="a-row">
                <label class="a-check" for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                <a class="a-link" href="{{ route('password.request') }}">Forgot your password?</a>
                @endif
            </div>

            <button class="a-btn" type="submit">Log in</button>
        </form>

        <p class="a-switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
</x-guest-layout>
