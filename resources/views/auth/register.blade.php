<x-guest-layout>
    <div class="auth-card auth-card--wide">
        <div class="auth-head">
            <h2>Create your account</h2>
            <p>Start reading, saving articles and publishing your own.</p>
        </div>

        @if ($errors->any())
        <div class="a-alert a-alert--error">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="a-field">
                <label class="a-label" for="name">Name</label>
                <input class="a-input" id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your full name">
            </div>

            <div class="a-field">
                <label class="a-label" for="phone">Phone</label>
                <input class="a-input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="01xxxxxxxxx">
            </div>

            <div class="a-field">
                <label class="a-label" for="email">Email</label>
                <input class="a-input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com">
            </div>

            <div class="a-field">
                <label class="a-label" for="password">Password</label>
                <input class="a-input" id="password" type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters">
            </div>

            <div class="a-field">
                <label class="a-label" for="password_confirmation">Confirm password</label>
                <input class="a-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat your password">
            </div>

            <div class="a-row">
                <label class="a-check" for="rule_id">
                    <input id="rule_id" type="checkbox" name="rule_id">
                    <span>I want to publish as an author</span>
                </label>
            </div>

            <button class="a-btn" type="submit">Create account</button>
        </form>

        <p class="a-switch">Already registered? <a href="{{ route('login') }}">Log in</a></p>
    </div>
</x-guest-layout>
