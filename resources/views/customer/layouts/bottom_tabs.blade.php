<nav class="bottom-nav" role="navigation"
    style="position:fixed;bottom:0;left:0;right:0;z-index:60;background:var(--card);border-top:1px solid var(--border);">
    <div class="container">
        <div class="bottom-nav-content" style="display:flex;justify-content:space-around;padding:0.75rem 0;">
            <a href="{{ route('customer.dashboard') }}" aria-label="Home"
                class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                    <path d="M9 22V12h6v10"></path>
                </svg>
                <span>Home</span>
            </a>

            <a href="{{ route('customer.bookings') }}" aria-label="Bookings"
                class="nav-item {{ (request()->routeIs('customer.bookings') || request()->routeIs('customer.booking-details')) ? 'active' : '' }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>Bookings</span>
            </a>

            <a href="{{ route('customer.profile') }}" aria-label="Profile"
                class="nav-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>Account</span>
            </a>
        </div>
    </div>
</nav>