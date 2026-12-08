@php
    // Auth pages read the theme from the URL (?theme=dark) and remember the
    // choice in localStorage. No server-side session write is needed.
    $initialTheme = request('theme') === 'dark' ? 'dark' : 'light';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $initialTheme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings->site_name }} | @yield('title')</title>
    <link rel="icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('temp/custom/site/auth.css') }}">

    @section('styles')
    @show

    <script>
        // Apply the stored theme before paint to avoid a flash.
        (function () {
            try {
                var saved = localStorage.getItem('gg-theme');
                var param = new URLSearchParams(location.search).get('theme');
                var theme = param === 'dark' || param === 'light' ? param : (saved || document.documentElement.dataset.theme || 'light');
                document.documentElement.dataset.theme = theme;
            } catch (e) {}
        })();
    </script>
</head>
<body>
    @yield('content')

    @section('scripts')
        <script>
            (function () {
                var root = document.documentElement;
                var buttons = document.querySelectorAll('[data-theme-toggle]');
                function sync() {
                    var dark = root.dataset.theme === 'dark';
                    buttons.forEach(function (b) {
                        b.setAttribute('aria-pressed', dark ? 'true' : 'false');
                        var label = b.querySelector('[data-theme-label]');
                        if (label) label.textContent = dark ? 'Light mode' : 'Dark mode';
                    });
                }
                buttons.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
                        root.dataset.theme = next;
                        try { localStorage.setItem('gg-theme', next); } catch (e) {}
                        sync();
                    });
                });
                sync();
            })();
        </script>
    @show
</body>
</html>