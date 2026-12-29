<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }} · Sign in</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('site/Style/css/auth.css') }}">
</head>

<body class="auth-body">
    <div class="auth-shell">
        <aside class="auth-aside">
            <a class="auth-brand" href="{{ route('home') }}">
                <span class="auth-brand__mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M8 7c0 5.2 2.4 7.6 8.5 7.6"/></svg></span> {{ config('app.name') }}
            </a>

            <div class="auth-aside__body">
                <span class="auth-aside__eyebrow">Content management</span>
                <h1>Everything your editorial team needs, in one clean dashboard.</h1>
                <p>Publish articles, organise categories and keep an eye on comments — all from one place.</p>
                <ul class="auth-points">
                    <li><i class="fas fa-check"></i> Publish and edit articles with images in a few clicks.</li>
                    <li><i class="fas fa-check"></i> Four roles: reader, author, manager and admin.</li>
                    <li><i class="fas fa-check"></i> Built to work on a phone as well as a desktop.</li>
                </ul>
            </div>

            <div class="auth-aside__foot">
                <span><b>18</b> screens</span>
                <span><b>4</b> roles</span>
                <span><b>100%</b> responsive</span>
            </div>
        </aside>

        <main class="auth-main">
            {{ $slot }}
        </main>
    </div>
</body>

</html>
