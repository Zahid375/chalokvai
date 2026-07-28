<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'App'))</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <style>
        body {
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
            padding: 0;
            margin: 0;
            background: #f7f7fb;
            color: #1a1a1a
        }
    </style>
    @yield('styles')
    @include('partials.pwa_tags')
</head>

<body>
    @if(session('clear_local_storage'))
        <script>
            (function () {
                try {
                    localStorage.clear();
                    console.info('localStorage cleared after login (app layout)');
                } catch (e) { console.warn('Failed to clear localStorage', e); }
            })();
        </script>
    @endif
    <div class="container" style="max-width:980px;margin:18px auto;">
        @if (session('status'))
            <div style="padding:12px;border-radius:6px;background:#e6fffa;color:#03585b;margin-bottom:12px;">
                {{ session('status') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="{{ asset('assets/js/app.js') }}"></script>
    @yield('scripts')
    @include('partials.pwa_scripts')
</body>

</html>
