<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - @yield('title', '')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body>
    <div style="display:flex;min-height:100vh;">
        <aside style="width:220px;padding:18px;background:#f5f5f5;">
            <h3>Admin Console</h3>
            <nav>
                <ul style="list-style:none;padding:0;margin:0;">
                    <li style="margin:8px 0;"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li style="margin:8px 0;"><a href="{{ route('admin.wallets.index') }}">Driver Wallets</a></li>
                    <li style="margin:8px 0;"><a href="{{ route('admin.withdraws.index') }}">Withdraw Requests</a></li>
                    <li style="margin:8px 0;"><a href="{{ route('admin.ride-history.index') }}">Ride History</a></li>
                    <li style="margin:8px 0;"><a href="{{ route('admin.fare-settings.edit') }}">Fare Settings</a></li>
                </ul>
            </nav>
        </aside>

        <main style="flex:1;padding:18px;">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>

</html>
