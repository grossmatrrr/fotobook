<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">


        <link rel="icon" type="image/x-icon" href="{{ asset('facebook.svg') }}?v=2">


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


        @include('layouts.footer')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
