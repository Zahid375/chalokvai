@php
    $__atb = app(\App\Http\Controllers\Customer\ActiveTripPanelController::class)->getData();
    extract($__atb);
@endphp

@if($activeBooking)
    @php
        $bookingStatus  = strtolower($activeBooking->booking_status ?? 'pending');
        $bookingId      = $activeBooking->id;
        $paymentStatus  = strtolower($activeBooking->payment_status ?? 'pending');
        $pm             = strtolower($activeBooking->payment_method ?? $activeBooking->payment_methode ?? 'cash');
        $isBkash        = in_array($pm, ['bkash', 'b-kash']);
        $bkashColor     = '#E3136A';

        // Left label per status
        $leftLabel = match(true) {
            in_array($bookingStatus, ['picked_up'])                => 'Driver Picked Up',
            in_array($bookingStatus, ['in_progress'])              => 'Trip In Progress',
            in_array($bookingStatus, ['completed'])                => 'Trip Completed',
            in_array($bookingStatus, ['accepted', 'confirmed'])    => 'Driver Assigned',
            in_array($bookingStatus, ['pending'])                  => 'Booking Placed',
            default => ucfirst(str_replace('_', ' ', $bookingStatus)),
        };

        // Right button label per status
        $rightLabel = match(true) {
            in_array($bookingStatus, ['picked_up'])                      => 'Picked Up',
            in_array($bookingStatus, ['in_progress'])                    => 'In Progress',
            in_array($bookingStatus, ['completed']) && ($pm === 'cash')  => 'View Details',
            in_array($bookingStatus, ['completed'])                      => 'Pay Now',
            in_array($bookingStatus, ['accepted', 'confirmed', 'pending']) => 'View Details',
            default => 'View Details',
        };

        // Dynamic PIN Title
        $pinTitle = match(true) {
            $bookingStatus === 'picked_up' => 'Start Trip PIN',
            in_array($bookingStatus, ['in_progress', 'completed']) => 'Trip End PIN',
            default => 'Verification PIN'
        };

        // Always show the right arrow on the action button
        $showArrow = true;

        // Primary bar tap destination
        $detailsUrl = route('customer.booking-details', $bookingId);
        $payUrl     = $isBkash
                        ? route('customer.booking.pay.bkash', $bookingId)
                        : route('customer.payment.method', $bookingId);
        $mainBarHref = ($bookingStatus === 'completed' && $pm !== 'cash') ? $payUrl : $detailsUrl;
@endphp

    {{-- ═══════════════════════════════════════════════════════════
         Simple fixed active-trip bar — no drawer, no swipe
    ═══════════════════════════════════════════════════════════ --}}
    <div id="activeTripBar"
         style="position:fixed;
                bottom:var(--bottom-nav-h, 80px);
                left:0;right:0;z-index:55;">

        {{-- ── PIN Verification Bar (on top) ───────────────── --}}
        @if(!empty($verificationPin))
            <div style="
                background: #ffffff;
                padding: 10px 16px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
                border-bottom: 1px solid #f3f4f6;
            ">
                <div style="display:flex;flex-direction:column;gap:1px;flex:1;">
                    <span style="color:#000;font-size:0.85rem;font-weight:800;letter-spacing:-0.2px;line-height:1;">
                        {{ $pinTitle }}
                    </span>
                    <span style="color:#666;font-size:0.65rem;font-weight:500;">
                        Share this code with your driver
                    </span>
                </div>
                <div style="background:#f3f4f6;padding:4px 12px;border-radius:8px;border:1px solid #e5e7eb;flex-shrink:0;">
                    <span style="color:#000;font-family:monospace;font-size:1.3rem;font-weight:900;letter-spacing:2px;line-height:1;">
                        {{ $verificationPin }}
                    </span>
                </div>
            </div>
        @endif

        {{-- ── Main Status Bar ───────────────────────────────── --}}
        <div style="
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 -3px 12px rgba(0,0,0,0.12);
        ">
            {{-- Left: context label --}}
            <div style="display:flex;align-items:center;min-width:0;flex:1;">
                <span style="color:#fff;font-size:0.85rem;font-weight:800;line-height:1.2;
                             white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $leftLabel }}
                </span>
            </div>

            {{-- Right: Clickable action button --}}
            <div style="display:flex;justify-content:flex-end;min-width:0;">
                <a href="{{ $mainBarHref }}" style="text-decoration:none;
                    display:flex;align-items:center;gap:4px;
                    background:rgba(255,255,255,0.22);
                    border:1px solid rgba(255,255,255,0.4);
                    padding:6px 12px;border-radius:10px;">
                    <span style="color:#fff;font-size:0.75rem;font-weight:800;white-space:nowrap;">
                        {{ $rightLabel }}
                    </span>
                    @if($showArrow)
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                             stroke="#fff" stroke-width="4"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                    @endif
                </a>
            </div>
        </div>{{-- end main bar --}}

        {{-- ── Payment Section (integrated) ──────── --}}
        @if($bookingStatus === 'completed' && $paymentStatus === 'pending')
            <div style="
                background: #fff9f5;
                border-top: 1px solid rgba(255, 107, 53, 0.1);
                display: flex;
                flex-direction: column;
            ">
                {{-- Choose / change payment method row --}}
                <a href="{{ route('customer.payment.method', $bookingId) }}"
                   style="text-decoration:none; color:inherit; display:block; padding: 12px 16px; border-bottom: 1px solid rgba(255, 107, 53, 0.05);">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:40px; height:40px; border-radius:10px;
                                        display:flex; align-items:center; justify-content:center;
                                        background:{{ $isBkash ? '#fff' : 'rgba(255, 107, 53, 0.08)' }};
                                        border:1px solid rgba(255, 107, 53, 0.1); overflow:hidden;">
                                @if($isBkash)
                                    <img src="/assets/customer/payment/bkash.png" alt="bKash"
                                         style="width:85%; height:85%; object-fit:contain;" />
                                @else
                                    <i class="fas fa-money-bill-wave" style="color:#FF6B35; font-size:1.2rem;"></i>
                                @endif
                            </div>
                            <div style="display:flex; flex-direction:column;">
                                <div style="font-weight:800; font-size:0.95rem; line-height:1.2; color:#000;">
                                    @if($isBkash)
                                        <span style="color:{{ $bkashColor }}">b</span>Kash Payment
                                    @else
                                        Cash Payment
                                    @endif
                                </div>
                                <div style="font-size:0.75rem; color:#666; font-weight:500;">Tap to change payment method</div>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right" style="color:#FF6B35; font-size:0.8rem; opacity:0.5;"></i>
                    </div>
                </a>

            </div>
        @endif

    </div>{{-- #activeTripBar --}}
@endif
