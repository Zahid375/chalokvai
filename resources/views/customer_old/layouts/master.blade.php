<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Driver Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('customer.partials.dashboard-styles')
    @stack('head-styles')
    <style>
        .main-content { margin-left: 0; padding: 2rem; padding-bottom: 140px; }
    </style>
    @stack('head-extra')
</head>
<body>
<div class="dashboard-container">
    <main class="main-content">
        @includeWhen(true, 'customer.layouts.header', [
            'backUrl' => $backUrl ?? null,
            'headerTitle' => $headerTitle ?? null,
            'headerSubtitle' => $headerSubtitle ?? null,
        ])

        @yield('content')

        @include('customer.layouts.bottom_tab')
    </main>
</div>

@stack('scripts')
</body>
</html>


