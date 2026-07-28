<nav class="bottom-tabs" role="tablist" aria-label="Bottom tabs" style="position:fixed;left:0;right:0;bottom:0;height:70px;background:#ffffff;border-top:1px solid #e9ecef;display:flex;justify-content:space-around;align-items:center;z-index:1200;box-shadow:0 -4px 12px rgba(0,0,0,0.04);">
    <a href="{{ route('customer.dashboard') }}" class="bottom-tab-btn {{ request()->routeIs('customer.dashboard') || request()->routeIs('customer.dashboard.home') ? 'active' : '' }}" data-tab="tab-1" aria-controls="tab-1" style="text-decoration:none;color:#000;">
        <span>Home</span>
    </a>
    <a href="{{ route('customer.bookings') }}" class="bottom-tab-btn {{ request()->routeIs('customer.bookings') || request()->routeIs('customer.dashboard.bookings') ? 'active' : '' }}" data-tab="tab-2" aria-controls="tab-2" style="text-decoration:none;color:#000;">
        <span>Bookings</span>
    </a>
    <a href="{{ route('customer.dashboard.profile') }}" class="bottom-tab-btn {{ request()->routeIs('customer.dashboard.profile') || request()->routeIs('customer.profile') ? 'active' : '' }}" data-tab="tab-3" aria-controls="tab-3" style="text-decoration:none;color:#000;">
        <span>Profile</span>
    </a>
</nav>
<style>
    .bottom-tabs .bottom-tab-btn { color: #000 !important; text-decoration: none; padding:8px 12px; }
    .bottom-tabs .bottom-tab-btn.active { font-weight: 700; border-top: 3px solid #667eea; color: #000 !important; }
    .bottom-tabs .bottom-tab-btn span { display:block; }
</style>


