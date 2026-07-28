@extends('customer.layouts.main')

@section('title', 'Change payment method')
@section('headerTitle', 'Change payment method')
@section('hideBottomTabs')@endsection
@section('headerLeft')
    <a href="{{ route('customer.dashboard') }}" aria-label="Back to dashboard" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;border:1px solid var(--border);background:#fff;color:#111;text-decoration:none;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
@endsection

@section('content')
    <div style="padding:16px;">
        <div style="margin-bottom:12px;">
            <h2 style="margin:0;font-size:1rem;font-weight:700;color:#111;">Choose your payment method</h2>
        </div>
        <form method="POST" action="{{ route('customer.payment.method.update', $booking->id) }}" style="margin:0;display:flex;flex-direction:column;gap:12px;">
            @csrf
            @php 
                $current = strtolower($booking->payment_method ?? '');
                $bkashColor = '#E3136A';
            @endphp
            <input type="hidden" name="payment_method" id="payment_method_input" value="{{ in_array($current, ['cash','bkash']) ? $current : '' }}" />

            <!-- Cash payment selectable card (no radio) -->
            <div class="card-option" data-method="cash" style="cursor:pointer;background:#ffffff;color:#111;border:2px solid {{ $current==='cash' ? '#f97316' : 'rgba(0,0,0,0.06)' }};border-radius:12px;padding:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:48px;height:48px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.04);overflow:hidden;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="2" y="6" width="20" height="12" rx="2" fill="#10b981" />
                            <circle cx="12" cy="12" r="2.5" fill="#fff" />
                        </svg>
                    </div>
                    <div style="display:flex;flex-direction:column;">
                        <div style="font-weight:700;font-size:1rem;line-height:1.2;color:#111;">Cash payment</div>
                        <div style="font-size:0.85rem;color:rgba(0,0,0,0.6);">Pay by cash to the driver</div>
                    </div>
                </div>
                <div class="tick-icon" style="display:{{ $current==='cash' ? 'flex' : 'none' }};align-items:center;justify-content:center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 6L9 17l-5-5" stroke="{{ $current==='cash' ? '#10b981' : '#6b7280' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>

            <!-- bKash payment selectable card (no radio) -->
            <div class="card-option" data-method="bkash" style="cursor:pointer;background:#ffffff;color:#111;border:2px solid {{ $current==='bkash' ? '#f97316' : 'rgba(0,0,0,0.06)' }};border-radius:12px;padding:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:48px;height:48px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.04);overflow:hidden;">
                        <img src="/assets/customer/payment/bkash.png" alt="bKash" style="width:100%;height:100%;object-fit:contain;" />
                    </div>
                    <div style="display:flex;flex-direction:column;">
                        <div style="font-weight:700;font-size:1rem;line-height:1.2;color:#111;">
                            <span style="color:{{ $bkashColor }}">b</span><span style="color:#111">Kash</span> payment
                        </div>
                        <div style="font-size:0.85rem;color:rgba(0,0,0,0.6);">Pay securely with bKash</div>
                    </div>
                </div>
                <div class="tick-icon" style="display:{{ $current==='bkash' ? 'flex' : 'none' }};align-items:center;justify-content:center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 6L9 17l-5-5" stroke="{{ $current==='bkash' ? '#10b981' : '#6b7280' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>

            <!-- Choose button -->
            <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;background:#f97316;color:#fff;border:none;border-radius:10px;padding:12px 14px;font-weight:700;">
                Choose
            </button>
        </form>
    </div>
@push('scripts')
<script>
    (function(){
        const input = document.getElementById('payment_method_input');
        const cards = document.querySelectorAll('.card-option');
        function updateVisual() {
            cards.forEach(card => {
                const method = card.getAttribute('data-method');
                const active = input.value === method;
                card.style.border = active ? '2px solid #f97316' : '2px solid rgba(0,0,0,0.06)';
                const tick = card.querySelector('.tick-icon');
                if (tick) {
                    tick.style.display = active ? 'flex' : 'none';
                    const path = tick.querySelector('path');
                    if (path) path.setAttribute('stroke', active ? '#10b981' : '#6b7280');
                }
            });
        }
        cards.forEach(card => {
            card.addEventListener('click', function(){
                input.value = this.getAttribute('data-method');
                updateVisual();
            });
        });
        updateVisual();
    })();
</script>
@endpush
@endsection
