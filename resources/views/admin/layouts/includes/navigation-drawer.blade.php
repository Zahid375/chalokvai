<!-- Custom Sidebar (redesigned) -->
@php $currentUser = auth()->user(); @endphp
<aside id="admin-sidebar" aria-label="Main menu">
    <style>
        #admin-sidebar {
            width: 261px;
            background: #071b3a;
            color: #ffffff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 22px 18px;
            box-sizing: border-box;
            border-top-right-radius: 0;
            position: fixed;
            /* Fixed position for drawer behavior */
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1200;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* ---------------------------------------------------------
           DESKTOP (Default > 992px)
           - Sidebar is OPEN (290px) by default.
           - .collapsed class makes it compact (72px).
        --------------------------------------------------------- */
        @media (min-width: 992px) {
            #admin-sidebar.collapsed {
                width: 72px !important;
                padding: 16px 8px;
            }
        }

        /* ---------------------------------------------------------
           TABLET (768px - 991.98px)
           - Sidebar is COLLAPSED (72px) by default (Icons only).
        --------------------------------------------------------- */
        @media (min-width: 768px) and (max-width: 991.98px) {
            #admin-sidebar {
                width: 72px;
                /* Default to icons only */
                padding: 16px 8px;
            }

            /* Tablet Expanded Mode */
            #admin-sidebar.expanded-tablet {
                width: 261px;
                padding: 22px 18px;
            }

            /* Hide text by default on tablet */
            #admin-sidebar:not(.expanded-tablet) .name,
            #admin-sidebar:not(.expanded-tablet) .phone,
            #admin-sidebar:not(.expanded-tablet) .group-title,
            #admin-sidebar:not(.expanded-tablet) .menu-item span,
            #admin-sidebar:not(.expanded-tablet) .collapse-item span {
                display: none;
            }

            #admin-sidebar:not(.expanded-tablet) .menu-item {
                justify-content: center;
                padding: 10px 6px;
            }

            #admin-sidebar:not(.expanded-tablet) .avatar {
                width: 40px;
                height: 40px;
            }

            #admin-sidebar:not(.expanded-tablet) .profile {
                padding-right: 0;
                margin-top: 20px;
                justify-content: center;
            }
        }


        /* ---------------------------------------------------------
           MOBILE (< 768px)
           - Sidebar is HIDDEN by default.
           - Toggle opens it as a drawer (overlay).
        --------------------------------------------------------- */
        @media (max-width: 767.98px) {
            #admin-sidebar {
                transform: translateX(-100%);
                /* Hidden off-screen */
                width: 261px;
                /* Full width when open */
            }

            #admin-sidebar.show-drawer {
                transform: translateX(0);
                /* Slide in */
                box-shadow: 0 0 50px rgba(0, 0, 0, 0.5);
            }
        }


        /* ---------------------------------------------------------
           Common Collapsed/Icon-Only Styles
           (Applied when .collapsed on Desktop OR default on Tablet)
        --------------------------------------------------------- */

        /* Helper to hide text elements */
        #admin-sidebar.collapsed .name,
        #admin-sidebar.collapsed .phone,
        #admin-sidebar.collapsed .group-title,
        #admin-sidebar.collapsed .menu-item span,
        #admin-sidebar.collapsed .collapse-item span {
            display: none;
        }

        #admin-sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 10px 6px;
        }

        #admin-sidebar.collapsed .avatar {
            width: 40px;
            height: 40px;
        }

        #admin-sidebar.collapsed .profile {
            padding-right: 0;
            margin-top: 0;
            /* Removed large margin to fix empty space */
            justify-content: center;
        }


        /* Hover-expansion for single row when in icon-only mode */
        #admin-sidebar .menu-item {
            position: relative;
        }

        /* Hover Label Logic for Icon-Only Modes */
        .hover-label {
            display: none;
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: #ffffff;
            color: #071b3a;
            padding: 8px 12px;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(11, 22, 40, 0.16);
            white-space: nowrap;
            font-weight: 700;
            margin-left: 8px;
            z-index: 99999;
            pointer-events: none;
        }

        /* Show hover label only when collapsed (Desktop) or Tablet (Default) */
        #admin-sidebar.collapsed .menu-item.expanded .hover-label {
            display: block;
        }

        @media (min-width: 768px) and (max-width: 991.98px) {
            #admin-sidebar:not(.expanded-tablet) .menu-item.expanded .hover-label {
                display: block;
            }
        }


        /* Profile Section */
        #admin-sidebar .profile {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px;
            flex: 0 0 auto;
        }

        #admin-sidebar .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.06);
        }

        #admin-sidebar .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        #admin-sidebar .avatar-initials {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.6px;
        }

        #admin-sidebar .profile .name {
            font-weight: 700;
            font-size: 1rem;
            margin: 0;
        }

        #admin-sidebar .profile .phone {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.75);
            margin: 0;
        }

        /* Scrollable Nav */
        #admin-sidebar nav {
            margin-top: 8px;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 6px;
            scrollbar-width: none;
        }

        #admin-sidebar nav::-webkit-scrollbar {
            display: none;
        }


        #admin-sidebar .menu-group {
            margin-top: 18px;
        }

        #admin-sidebar .group-title {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.45);
            margin: 8px 0 10px 6px;
            font-weight: 700;
        }

        #admin-sidebar .menu-item {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 10.5px 8px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            margin-bottom: 6px;
            transition: all .12s ease;
            font-weight: 600;
        }

        #admin-sidebar .menu-item i {
            width: 22px;
            text-align: center;
            color: inherit;
            font-size: 1.05rem;
        }

        #admin-sidebar .menu-item:hover {
            background: rgba(255, 255, 255, 0.03);
            transform: translateX(4px);
        }

        #admin-sidebar .menu-item.active {
            background: #ffffff;
            color: #0b0b0b;
            box-shadow: 0 8px 24px rgba(11, 22, 40, 0.25);
        }

        #admin-sidebar .menu-item.active i {
            color: #2563eb;
        }

        #admin-sidebar .collapse-item.active {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            font-weight: 700;
        }

        #admin-sidebar .collapse-item.active i {
            color: #2563eb !important;
        }

        #admin-sidebar .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.04);
            margin: 14px 0;
            border-radius: 2px;
        }

        /* Remove internal toggle button styles as requested */
        .sidebar-toggle-btn {
            display: none !important;
        }

        /* ---------------------------------------------------------
           Content Wrapper Margin Adjustment (Desktop/Tablet)
           - Using sibling selectors to adjust content margin based on sidebar state.
           - Assumes #admin-sidebar is a sibling preceding #content-wrapper.
        --------------------------------------------------------- */

        @media (min-width: 992px) {
            /* Default: Sidebar Open (290px) */
            /* We target #content-wrapper via sibling combinator ~ if structure allows,
               or generally if we can. Since this style is scoped here, let's use sibling. */
        }
    </style>

    <!-- Add global styles for content-wrapper adjustment outside scoped style block if needed,
         or just use global selectors here since style tags are global in HTML body. -->
    <style>
        /* Large Desktop (>= 992px) */
        @media (min-width: 992px) {
            #content-wrapper {
                margin-left: 261px;
                transition: margin-left 0.3s ease;
                width: auto;
            }

            /* When Sidebar is Collapsed */
            #admin-sidebar.collapsed~#content-wrapper {
                margin-left: 72px;
            }
        }

        /* Tablet (768px - 992px) */
        @media (min-width: 768px) and (max-width: 991.98px) {

            /* Default: Sidebar Collapsed (72px) */
            #content-wrapper {
                margin-left: 72px;
                transition: margin-left 0.3s ease;
                width: auto;
            }

            /* When Sidebar is Expanded */
            #admin-sidebar.expanded-tablet~#content-wrapper {
                margin-left: 261px;
            }
        }

        /* Mobile (< 768px) */
        @media (max-width: 767.98px) {
            #content-wrapper {
                margin-left: 0 !important;
            }
        }
    </style>

    <!-- Internal Toggle Button REMOVED as per request -->

    <div class="profile" role="region" aria-label="User profile">
        <div class="avatar" aria-hidden="true">
            @if ($currentUser && $currentUser->avatar)
                <img src="{{ asset('storage/' . $currentUser->avatar) }}" alt="avatar">
            @else
                @php
                    $displayName = $currentUser ? trim($currentUser->name) : 'Admin';
                    $parts = preg_split('/\s+/', $displayName, -1, PREG_SPLIT_NO_EMPTY);
                    $initials = '';
                    foreach ($parts as $p) {
                        $initials .= mb_strtoupper(mb_substr($p, 0, 1));
                        if (mb_strlen($initials) >= 2) {
                            break;
                        }
                    }
                    if ($initials === '') {
                        $initials = 'A';
                    }
                @endphp
                <div class="avatar-initials" title="{{ $displayName }}">{{ $initials }}</div>
            @endif
        </div>
        <div>
            <div class="name">{{ $currentUser ? $currentUser->name : 'Admin' }}</div>
            <div class="phone">{{ $currentUser ? $currentUser->phone ?? '' : '' }}</div>
        </div>
    </div>

    <nav>
        <!-- Keep previous detailed menu groups and items -->
        <div class="menu-group">
            @can('menu.dashboard')
                <a class="menu-item {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                    href="{{ url('admin/dashboard') }}">
                    <i class="fas fa-tachometer-alt" style="color:#2563eb"></i><span>Dashboard</span>
                </a>
            @endcan
            @can('menu.sms')
                <a class="menu-item {{ request()->is('admin/sms*') ? 'active' : '' }}"
                    href="{{ route('admin.sms.index') }}">
                    <i class="fas fa-comment-dots" style="color:#10b981"></i><span>Send SMS</span>
                </a>
            @endcan
            @can('menu.push_notifications')
                <a class="menu-item {{ request()->is('admin/push*') ? 'active' : '' }}" href="{{ url('admin/push') }}">
                    <i class="fas fa-bell" style="color:#7c3aed"></i><span>Push Notifications</span>
                </a>
            @endcan
        </div>

        <div class="divider"></div>

        <div class="menu-group">
            {{-- <div class="group-title">Customer Management</div> --}}
            @can('menu.customers')
                <a class="menu-item {{ request()->is('admin/customers*') ? 'active' : '' }}"
                    href="{{ url('admin/customers') }}">
                    <i class="fas fa-users" style="color:#06b6d4"></i><span>Manage Customer</span>
                </a>
            @endcan
        </div>

        <div class="menu-group">
            @php
                $isCrmActive = request()->is('admin/crm*');
            @endphp
            @can('menu.crm')
                <li class="nav-item" style="list-style:none;margin:0;padding:0;">
                    <a class="menu-item {{ $isCrmActive ? 'active' : 'collapsed' }}" href="#" data-toggle="collapse"
                        data-target="#collapseCRM" aria-expanded="{{ $isCrmActive ? 'true' : 'false' }}"
                        aria-controls="collapseCRM">
                        <i class="fas fa-handshake" style="color:#f59e0b"></i><span>CRM</span>
                        <i class="fas fa-chevron-down"
                            style="margin-left:auto;color:{{ $isCrmActive ? '#0b0b0b' : 'rgba(255,255,255,0.45)' }};font-size:0.8rem"></i>
                    </a>
                    <div id="collapseCRM" class="collapse {{ $isCrmActive ? 'show' : '' }}" aria-labelledby="headingCRM"
                        data-parent="#admin-sidebar" style="margin-top:8px;">
                        <div class="bg-transparent py-2 collapse-inner rounded" style="padding-left:8px;">
                            @can('tickets.view')
                                <a class="collapse-item {{ request()->is('admin/crm/tickets*') ? 'active' : '' }}"
                                    href="{{ route('admin.crm.tickets.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-envelope" style="width:22px;text-align:center;color:#3b82f6"></i>
                                    <span>Tickets</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                </li>
            @endcan
        </div>

        <div class="menu-group">
            @php
                $isDriverActive = request()->is(
                    'admin/drivers*',
                    'admin/driver-locations*',
                    'admin/wallets*',
                    'admin/withdraws*',
                    'admin/driver-referrals*',
                );
            @endphp
            @canany(['menu.drivers', 'menu.driver_locations', 'menu.wallets', 'menu.withdraws',
                'menu.driver_referrals'])
                <li class="nav-item" style="list-style:none;margin:0;padding:0;">
                    <a class="menu-item {{ $isDriverActive ? 'active' : 'collapsed' }}" href="#"
                        data-toggle="collapse" data-target="#collapseDriver"
                        aria-expanded="{{ $isDriverActive ? 'true' : 'false' }}" aria-controls="collapseDriver">
                        <i class="fas fa-id-card" style="color:#7c3aed"></i><span>Manage Driver</span>
                        <i class="fas fa-chevron-down"
                            style="margin-left:auto;color:{{ $isDriverActive ? '#0b0b0b' : 'rgba(255,255,255,0.45)' }};font-size:0.8rem"></i>
                    </a>
                    <div id="collapseDriver" class="collapse {{ $isDriverActive ? 'show' : '' }}"
                        aria-labelledby="headingDriver" data-parent="#admin-sidebar" style="margin-top:8px;">
                        <div class="bg-transparent py-2 collapse-inner rounded" style="padding-left:8px;">
                            @can('menu.drivers')
                                <a class="collapse-item {{ request()->is('admin/drivers*') ? 'active' : '' }}"
                                    href="{{ url('admin/drivers') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-user-tie" style="width:22px;text-align:center;color:#7c3aed"></i>
                                    <span>Driver Lists</span>
                                </a>
                            @endcan
                            @can('menu.driver_locations')
                                <a class="collapse-item {{ request()->is('admin/driver-locations*') ? 'active' : '' }}"
                                    href="{{ route('admin.driver-locations.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-map-marker-alt" style="width:22px;text-align:center;color:#ef4444"></i>
                                    <span>Driver Locations</span>
                                </a>
                            @endcan
                            @if ($currentUser && $currentUser->isAdmin())
                                @can('menu.wallets')
                                    <a class="collapse-item {{ request()->is('admin/wallets*') ? 'active' : '' }}"
                                        href="{{ route('admin.wallets.index') }}"
                                        style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                        <i class="fas fa-wallet" style="width:22px;text-align:center;color:#10b981"></i>
                                        <span>Driver Wallets</span>
                                    </a>
                                @endcan
                                @can('menu.withdraws')
                                    <a class="collapse-item {{ request()->is('admin/withdraws*') ? 'active' : '' }}"
                                        href="{{ route('admin.withdraws.index') }}"
                                        style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                        <i class="fas fa-hand-holding-usd"
                                            style="width:22px;text-align:center;color:#fb923c"></i>
                                        <span>Withdraw Requests</span>
                                    </a>
                                @endcan
                            @endif
                            @can('menu.driver_referrals')
                                <a class="collapse-item {{ request()->is('admin/driver-referrals*') ? 'active' : '' }}"
                                    href="{{ route('admin.driver-referrals.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-users-cog" style="width:22px;text-align:center;color:#8b5cf6"></i>
                                    <span>Driver Referrals</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                </li>
            @endcanany
        </div>

        <div class="menu-group">
            @can('menu.ratings')
                <a class="menu-item {{ request()->is('admin/ratings*') ? 'active' : '' }}"
                    href="{{ route('admin.ratings.index') }}">
                    <i class="fas fa-star" style="color:#f59e0b"></i><span>Manage Ratings</span>
                </a>
            @endcan
        </div>

        <div class="menu-group">
            @can('menu.bookings')
                <a class="menu-item {{ request()->is('admin/ride-history*') ? 'active' : '' }}"
                    href="{{ route('admin.ride-history.index') }}">
                    <i class="fas fa-history" style="color:#4f46e5"></i><span>Manage Bookings</span>
                </a>
            @endcan
        </div>

        <div class="menu-group">
            @if(auth()->user()->isAdmin())
                <a class="menu-item {{ request()->is('admin/offers*') ? 'active' : '' }}"
                    href="{{ route('admin.offers.index') }}">
                    <i class="fas fa-tag" style="color:#ec4899"></i><span>Manage Offers</span>
                </a>
            @endif
        </div>

        <div class="menu-group">
            <li class="nav-item" style="list-style:none;margin:0;padding:0;">
                @php
                    $isSettingsActive = request()->is(
                        'admin/fare-settings*',
                        'admin/wallet-settings*',
                        'admin/bonus-settings*',
                        'admin/penalty-settings*',
                        'admin/settings/saved-cities*',
                        'admin/terms*',
                        'admin/sms-templates*',
                        'admin/car-settings*',
                    );
                @endphp
                @canany(['menu.fare_settings', 'menu.wallet_settings', 'menu.bonus_settings', 'menu.saved_cities',
                    'menu.sms_templates', 'menu.terms_conditions', 'menu.car_settings'])
                    <a class="menu-item {{ $isSettingsActive ? 'active' : 'collapsed' }}" href="#"
                        data-toggle="collapse" data-target="#collapseSettings"
                        aria-expanded="{{ $isSettingsActive ? 'true' : 'false' }}" aria-controls="collapseSettings">
                        <i class="fas fa-cog" style="color:#0ea5e9"></i><span>Manage Settings</span>
                        <i class="fas fa-chevron-down"
                            style="margin-left:auto;color:{{ $isSettingsActive ? '#0b0b0b' : 'rgba(255,255,255,0.45)' }};font-size:0.8rem"></i>
                    </a>
                    <div id="collapseSettings" class="collapse {{ $isSettingsActive ? 'show' : '' }}"
                        aria-labelledby="headingSettings" data-parent="#admin-sidebar" style="margin-top:8px;">
                        <div class="bg-transparent py-2 collapse-inner rounded" style="padding-left:8px;">
                            @can('menu.fare_settings')
                                <a class="collapse-item {{ request()->is('admin/fare-settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.fare-settings.edit') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-calculator" style="width:22px;text-align:center;color:#06b6d4"></i>
                                    <span>Estimate Fare</span>
                                </a>
                            @endcan
                            @can('menu.wallet_settings')
                                <a class="collapse-item {{ request()->is('admin/wallet-settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.wallet-settings.edit') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-wallet" style="width:22px;text-align:center;color:#10b981"></i>
                                    <span>Wallet Settings</span>
                                </a>
                            @endcan
                            @can('menu.bonus_settings')
                                <a class="collapse-item {{ request()->is('admin/bonus-settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.bonus-settings.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-gift" style="width:22px;text-align:center;color:#ec4899"></i>
                                    <span>Bonus Settings</span>
                                </a>
                            @endcan
                            {{-- @can('penalty.view') --}}
                                <a class="collapse-item {{ request()->is('admin/penalty-settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.penalty-settings.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-gavel" style="width:22px;text-align:center;color:#ef4444"></i>
                                    <span>Penalty Settings</span>
                                </a>
                            {{-- @endcan --}}
                            @can('menu.saved_cities')
                                <a class="collapse-item {{ request()->is('admin/settings/saved-cities*') ? 'active' : '' }}"
                                    href="{{ route('admin.settings.saved-cities') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-map-marked-alt" style="width:22px;text-align:center;color:#10b981"></i>
                                    <span>Location Boundary</span>
                                </a>
                            @endcan
                            @can('menu.sms_templates')
                                <a class="collapse-item {{ request()->is('admin/sms-templates*') ? 'active' : '' }}"
                                    href="{{ route('admin.sms-templates.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-comment-alt" style="width:22px;text-align:center;color:#10b981"></i>
                                    <span>SMS Templates</span>
                                </a>
                            @endcan
                            @can('menu.terms_conditions')
                                <a class="collapse-item {{ request()->is('admin/terms*') ? 'active' : '' }}"
                                    href="{{ route('admin.terms.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-file-alt" style="width:22px;text-align:center;color:#f59e0b"></i>
                                    <span>Terms &amp; Conditions</span>
                                </a>
                            @endcan
                            @can('menu.car_settings')
                                <a class="collapse-item {{ request()->is('admin/car-settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.car-settings.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-car" style="width:22px;text-align:center;color:#3b82f6"></i>
                                    <span>Car Types</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                @endcanany
            </li>
        </div>

        <div class="menu-group">
            @php
                $isAccessActive = request()->is('admin/roles*', 'admin/users*');
            @endphp
            @canany(['menu.access_control'])
                <li class="nav-item" style="list-style:none;margin:0;padding:0;">
                    <a class="menu-item {{ $isAccessActive ? 'active' : 'collapsed' }}" href="#"
                        data-toggle="collapse" data-target="#collapseAccess"
                        aria-expanded="{{ $isAccessActive ? 'true' : 'false' }}" aria-controls="collapseAccess">
                        <i class="fas fa-user-shield" style="color:#ef4444"></i><span>Users & Security</span>
                        <i class="fas fa-chevron-down"
                            style="margin-left:auto;color:{{ $isAccessActive ? '#0b0b0b' : 'rgba(255,255,255,0.45)' }};font-size:0.8rem"></i>
                    </a>
                    <div id="collapseAccess" class="collapse {{ $isAccessActive ? 'show' : '' }}"
                        aria-labelledby="headingAccess" data-parent="#admin-sidebar" style="margin-top:8px;">
                        <div class="bg-transparent py-2 collapse-inner rounded" style="padding-left:8px;">
                            @can('menu.access_control')
                                <a class="collapse-item {{ request()->is('admin/roles*') ? 'active' : '' }}"
                                    href="{{ url('admin/roles') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-user-tag" style="width:22px;text-align:center;color:#f59e0b"></i>
                                    <span>User Roles</span>
                                </a>
                                <a class="collapse-item {{ request()->is('admin/users*') ? 'active' : '' }}"
                                    href="{{ route('admin.users.index') }}"
                                    style="display:flex;align-items:center;gap:10px;padding:9px 8px;border-radius:8px;color:inherit;text-decoration:none;">
                                    <i class="fas fa-users-cog" style="width:22px;text-align:center;color:#3b82f6"></i>
                                    <span>Manage Users</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                </li>
            @endcanany
        </div>

        <div class="divider"></div>
    </nav>
</aside>
<script>
    (function() {
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('admin-sidebar');
            const toggleBtn = document.getElementById('sidebarToggleTop'); // Use global header toggle
            if (!sidebar || !toggleBtn) return;

            function toggleSidebar() {
                const width = window.innerWidth;

                if (width >= 992) {
                    // Desktop: Toggle collapsed class (290px <-> 72px)
                    const isCollapsed = sidebar.classList.toggle('collapsed');
                    localStorage.setItem('adminSidebarCollapsed', isCollapsed ? '1' : '0');
                } else if (width >= 768) {
                    // Tablet: Toggle expanded-tablet class (72px <-> 290px)
                    // Default is 72px (icons), toggle makes it 290px
                    sidebar.classList.toggle('expanded-tablet');
                } else {
                    // Mobile: Toggle drawer (hidden <-> visible)
                    sidebar.classList.toggle('show-drawer');
                }
            }

            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Toggle clicked');
                toggleSidebar();
            });

            // Restore Desktop State
            if (window.innerWidth >= 992) {
                if (localStorage.getItem('adminSidebarCollapsed') === '1') {
                    sidebar.classList.add('collapsed');
                } else {
                    sidebar.classList.remove('collapsed');
                }
            }

            // Hover logic for icons in collapsed mode
            const menuItems = sidebar.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    const width = window.innerWidth;
                    // Check if we are in a "collapsed" state where hover needs labels
                    // Desktop + collapsed OR Tablet + NOT expanded
                    const isCompact = (width >= 992 && sidebar.classList.contains(
                            'collapsed')) ||
                        (width >= 768 && width < 992 && !sidebar.classList.contains(
                            'expanded-tablet'));

                    if (!isCompact) return;

                    // create hover-label if missing
                    let lbl = item.querySelector('.hover-label');
                    const textSpan = item.querySelector('span');
                    const labelText = textSpan ? textSpan.textContent.trim() : item
                        .getAttribute('aria-label') || '';
                    if (!lbl) {
                        lbl = document.createElement('span');
                        lbl.className = 'hover-label';
                        item.appendChild(lbl);
                    }
                    lbl.textContent = labelText;
                    item.classList.add('expanded');
                });
                item.addEventListener('mouseleave', function() {
                    item.classList.remove('expanded');
                    const lbl = item.querySelector('.hover-label');
                    if (lbl) lbl.textContent = '';
                });
            });

            // Close drawer on mobile when clicking outside
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 768 && sidebar.classList.contains('show-drawer')) {
                    if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                        sidebar.classList.remove('show-drawer');
                    }
                }
            });
        });
    })();
</script>
