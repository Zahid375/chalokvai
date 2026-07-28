<div class="app-header" role="banner" style="position:sticky;top:0;z-index:60;background:var(--card);border-bottom:1px solid var(--border);">
    <div class="container">
        <div class="header-content" style="display:flex;justify-content:space-between;align-items:center;padding:1rem 0;">
            <div class="header-left-container" style="display:flex;align-items:center;gap:12px;">
                {{-- Optional left slot (e.g. back button) --}}
                <div class="header-left" style="display:flex;align-items:center;">
                    @hasSection('headerLeft')
                        @yield('headerLeft')
                    @endif
                </div>
                {{-- Logo shown on mobile only; hidden on larger screens via CSS --}}
                <div class="header-logo">
                @php
                    $logoFile = public_path('assets/customer/logo.png');
                @endphp
                @if (file_exists($logoFile))
                    <a href="{{ route('customer.dashboard') }}">
                        <img src="{{ asset('assets/customer/logo.png') }}" alt="Logo" style="height:36px;object-fit:contain;">
                    </a>
                @else
                    {{-- fallback inline SVG logo so something always shows on mobile --}}
                    <a href="{{ route('customer.dashboard') }}" style="display:inline-block;">
                        <svg width="40" height="40" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo">
                            <rect width="64" height="64" rx="10" fill="#fff8f3"/>
                            <g transform="translate(8,8) scale(0.75)">
                                <path d="M28 2 L36 18 L50 22 L38 34 L40 50 L28 42 L16 50 L18 34 L6 22 L20 18 Z" fill="#FF6B35"/>
                            </g>
                        </svg>
                    </a>
                @endif
                </div>

                <div class="header-title desktop-only" style="display:flex;flex-direction:column;">
                @if(View::hasSection('headerTitle'))
                    <h1>@yield('headerTitle')</h1>
                @elseif(isset($headerTitle))
                    <h1>{{ $headerTitle }}</h1>
                @else
                    <h1>Dashboard</h1>
                @endif
                @if(View::hasSection('headerSubtitle'))
                    <p style="margin:4px 0 0 0;font-size:0.95rem;color:var(--muted-foreground);">@yield('headerSubtitle')</p>
                @elseif(isset($headerSubtitle) && $headerSubtitle)
                    <p style="margin:4px 0 0 0;font-size:0.95rem;color:var(--muted-foreground);">{{ $headerSubtitle }}</p>
                @endif
            </div>

            </div>

            <div class="header-actions">
                {{-- page-specific actions --}}
                @hasSection('header-actions')
                    @yield('header-actions')
                @elseif(isset($headerActions) && is_string($headerActions))
                    {!! $headerActions !!}
                @endif
            </div>
        </div>
    </div>
</div>


