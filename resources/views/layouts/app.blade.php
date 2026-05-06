<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Exam Reports')</title>
        <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
    </head>
    <body>
        <header class="app-header">
            <div class="container header-inner">
                <a href="{{ route('reports.index') }}" class="brand">ExamTrack Reports</a>
                <nav class="main-nav">
                    <a href="{{ route('reports.index') }}">Reports</a>
                </nav>
            </div>
        </header>

        <main class="container page-content">
            @yield('content')
        </main>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            window.jQuery || document.write('<script src="{{ asset('js/jquery-lite.js') }}"><\/script>');
        </script>
        <script src="{{ asset('js/reports.js') }}"></script>
    </body>
</html>
