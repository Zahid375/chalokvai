<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        @if(auth()->user()->avatar)
            <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="user-avatar">
        @else
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
        @endif
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="{{ route('customer.dashboard') }}" class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('customer.bookings') }}" class="nav-link {{ request()->routeIs('customer.bookings*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                My Bookings
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('customer.profile') }}" class="nav-link {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                <i class="fas fa-user-cog"></i>
                Profile Settings
            </a>
        </div>
        <div class="nav-item">
            <a href="/" class="nav-link">
                <i class="fas fa-plus-circle"></i>
                New Booking
            </a>
        </div>
        <div class="nav-item">
            <form method="POST" action="{{ route('customer.logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-link" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
    </nav>
</aside>
