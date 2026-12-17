<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">


        <link rel="icon" type="image/svg+xml" href="{{ asset('facebook.svg') }}?v=3" sizes="any">


        <title>{{ Request::is('/') ? ' otobook — log in or sign up' : ' otobook' }}</title>


        <script>
            document.documentElement.setAttribute(
                'data-bs-theme',
                localStorage.getItem('theme') || 'dark'
            );
        </script>

        <!-- styles/scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="site-layout">
        <main class="site-main">
            @yield('content')
        </main>

        <div class="page-transition" data-page-transition-overlay role="status" aria-live="polite" aria-hidden="true" hidden>
            <div class="page-transition-card">
                <span class="page-transition-spinner" aria-hidden="true"></span>
                <p class="page-transition-title" data-page-transition-message>Just a moment…</p>
                <p class="page-transition-caption" data-page-transition-caption>Getting your gallery ready</p>
            </div>
        </div>


        @include('layouts.footer')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
