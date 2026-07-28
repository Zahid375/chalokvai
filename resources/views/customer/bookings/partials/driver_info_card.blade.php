{{-- ── Driver Info Card (Reusable Partial) ────────────────────────────────── --}}
@if(!empty($driverUser) && in_array(strtolower($booking->booking_status ?? ''), ['accepted', 'picked_up', 'in_progress', 'completed']))
    <div style="margin:0 0 1.5rem;background:#fff;border:1px solid #f0f0f0;border-radius:12px;
                padding:16px 18px;display:flex;align-items:center;gap:15px;
                box-shadow:0 2px 10px rgba(0,0,0,0.03);">

        {{-- Left: Avatar + Rating --}}
        <div style="flex-shrink:0;">
            <div style="width:58px;height:58px;position:relative;margin-bottom:8px;">
                @if($driverAvatarUrl)
                    <img src="{{ $driverAvatarUrl }}" alt="{{ $driverName }}"
                         style="width:58px;height:58px;border-radius:50%;object-fit:cover;border:2px solid #fff;box-shadow: 0 2px 5px rgba(0,0,0,0.1);"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div style="display:none;width:58px;height:58px;border-radius:50%;background:#FF6B35;
                                align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem;">
                        {{ $driverInitials }}
                    </div>
                @else
                    <div style="display:flex;width:58px;height:58px;border-radius:50%;background:#FF6B35;
                                align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem;">
                        {{ $driverInitials }}
                    </div>
                @endif

                {{-- Star rating badge (Overlapping) --}}
                @if(isset($driverRating) && $driverRating > 0)
                    <div style="position:absolute;bottom:-6px;left:50%;transform:translateX(-50%);
                                display:inline-flex;align-items:center;gap:3px;background:#fff;
                                border:1px solid #eee;border-radius:6px;padding:2px 6px;
                                box-shadow: 0 2px 4px rgba(0,0,0,0.08);white-space:nowrap;z-index:1;">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="#f59e0b">
                            <path d="M12 .587l3.668 7.431 8.2 1.193-5.934 5.787 1.402 8.168L12 18.896l-7.336 3.87 1.402-8.168L.132 9.211l8.2-1.193L12 .587z"/>
                        </svg>
                        <span style="font-size:0.75rem;font-weight:800;color:#111;line-height:1;">{{ number_format($driverRating, 1) }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Middle: Name, subtitle, report link (Centered within avatar height) --}}
        <div style="flex:1;min-width:0;display:flex;flex-direction:column;justify-content:center;height:58px;gap:2px;">
            <p style="margin:0;font-size:1.05rem;font-weight:700;color:#111;line-height:1;
                       white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ $driverName }}
            </p>
            <p style="margin:0;font-size:0.85rem;color:#6b7280;line-height:1;">Your Driver Partner</p>
            <span style="font-size:0.75rem;color:#71717a;font-weight:500;line-height:1;margin-top:2px;">
                See driver verification report
            </span>
        </div>

        {{-- Right: Call + Message icon buttons (Side by Side) --}}
        <div style="display:flex;flex-direction:row;gap:10px;flex-shrink:0;align-items:center;">
            {{-- Call --}}
            @if(!empty($driverPhone))
                <a href="tel:{{ $driverPhone }}" aria-label="Call driver"
                   style="width:38px;height:38px;border-radius:50%;background:#f0fdf4;border:1px solid #dcfce7;
                          display:flex;align-items:center;justify-content:center;text-decoration:none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07
                                 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0
                                 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2
                                 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0
                                 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                    </svg>
                </a>
            @endif

            {{-- Message --}}
            @if(!empty($driverPhone))
                <a href="sms:{{ $driverPhone }}" aria-label="Message driver"
                   style="width:38px;height:38px;border-radius:50%;background:#eff6ff;border:1px solid #dbeafe;
                          display:flex;align-items:center;justify-content:center;text-decoration:none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
@endif
