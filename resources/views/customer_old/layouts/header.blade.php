<div class="booking-topbar" style="max-width:1100px;margin:0 auto 18px;padding:0 18px;display:flex;justify-content:space-between;align-items:center;">
    <div class="left" style="display:flex;align-items:center;gap:16px;">
        @if(empty($hideBack) && isset($backUrl) && $backUrl)
            <a href="{{ $backUrl }}" class="back-link" style="color:#333;font-size:26px;text-decoration:none;padding:8px;display:inline-flex;align-items:center;">
                <i class="fas fa-arrow-left"></i>
            </a>
        @endif

        <div class="title">
            @if(isset($headerTitle) && $headerTitle)
                <h2 style="margin:0;font-size:22px;font-weight:700;">{{ $headerTitle }}</h2>
            @endif
            @if(isset($headerSubtitle) && $headerSubtitle)
                <p class="subtitle" style="margin:0;color:#6c757d;font-size:13px;">{{ $headerSubtitle }}</p>
            @endif
        </div>
    </div>

    <div class="right">
        @hasSection('header-actions')
            @yield('header-actions')
        @endif
    </div>
</div>

<style>
    .booking-topbar .back-link { color:#333; font-size:26px; text-decoration:none; padding:8px; display:inline-flex; align-items:center; line-height:1; }
    .booking-topbar .title h2 { margin:0; font-size:22px; font-weight:700; }
    .booking-topbar .subtitle { margin:0; color:#6c757d; font-size:13px; }
    .booking-topbar .right .new-booking { background:#6b46c1; color:white; padding:8px 14px; border-radius:8px; text-decoration:none; display:inline-block; }
</style>