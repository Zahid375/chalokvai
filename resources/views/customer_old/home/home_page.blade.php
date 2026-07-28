@include('customer.home.partials.dashboard-styles')

<!-- FontAwesome (icons) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-4 pb-5">
    {{-- Dashboard home content --}}
    @include('customer.tabs.dashboard_home')

    {{-- include any page-scoped scripts --}}
    @include('customer.home.partials.dashboard-scripts')

    {{-- bottom tab bar --}}
    @include('customer.layouts.bottom_tab')
</div>


