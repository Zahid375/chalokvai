<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Driver Dashboard</title>
</head>

<body>
    <h1>Driver Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name ?? 'Driver' }}</p>
    <form method="POST" action="{{ route('driver.logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>

</html>
