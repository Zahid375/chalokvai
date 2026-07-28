<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('assets/customer/standalone-styles.css') }}">
    <!-- Load CSS before JS for better paint performance -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.cancel-booking-form').forEach(form => {
                form.addEventListener('submit', async function(e) {
                    if (form.getAttribute('data-submitting') === 'true') return;
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    
                    let bookingId = form.getAttribute('data-booking-id');
                    if(!bookingId) return;
                    
                    let submitBtn = form.querySelector('button[type="submit"]');
                    const restoreBtn = () => {
                        if(submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = '1';
                        }
                    };

                    if(submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.style.opacity = '0.7';
                    }

                    // --- STEP 1: Mandatory Reason Selection (Premium Rating-like Design) ---
                    const { value: result } = await Swal.fire({
                        title: 'Why are you cancelling?',
                        html: `
                            <div class="cancel-reasons-container" style="display:flex; flex-wrap:wrap; justify-content:center; gap:10px; margin-top:20px;">
                                @php
                                    $dynamicReasons = \App\Models\CancellationReason::active()->ofType('customer')->pluck('reason')->toArray();
                                    $allReasons = array_merge($dynamicReasons, ['Others']);
                                @endphp
                                @foreach($allReasons as $r)
                                    <div class="cancel-reason-badge" data-reason="{{ $r }}" 
                                         style="padding:8px 16px; border-radius:20px; border:1px solid #e5e7eb; cursor:pointer; font-size:0.9rem; font-weight:500; transition:all 0.2s; color:#4b5563;">
                                        {{ $r }}
                                    </div>
                                @endforeach
                            </div>
                            <div id="other-reason-container" style="display:none; margin-top:15px; text-align:left;">
                                <label style="font-size:0.85rem; color:#6b7280; margin-bottom:5px; display:block;">Please tell us more details</label>
                                <textarea id="cancel-comment" class="swal2-textarea" style="margin:0; width:100%; height:80px; border-radius:12px; font-size:0.9rem;" placeholder="Write your details here..."></textarea>
                            </div>
                            <style>
                                .cancel-reason-badge:hover { background:#f9fafb; border-color:#d1d5db; }
                                .cancel-reason-badge.active { background:#FF6B35; color:#fff; border-color:#FF6B35; box-shadow:0 4px 12px rgba(255,107,53,0.2); }
                            </style>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Continue',
                        confirmButtonColor: '#FF6B35',
                        cancelButtonText: 'Abort',
                        customClass: {
                            popup: 'premium-swal-popup',
                            title: 'premium-swal-title'
                        },
                        didOpen: () => {
                            const badges = Swal.getHtmlContainer().querySelectorAll('.cancel-reason-badge');
                            const otherContainer = Swal.getHtmlContainer().querySelector('#other-reason-container');
                            const commentInput = Swal.getHtmlContainer().querySelector('#cancel-comment');
                            
                            let selectedReason = '';

                            badges.forEach(badge => {
                                badge.addEventListener('click', () => {
                                    badges.forEach(b => b.classList.remove('active'));
                                    badge.classList.add('active');
                                    selectedReason = badge.dataset.reason;
                                    
                                    if (selectedReason === 'Others') {
                                        otherContainer.style.display = 'block';
                                        commentInput.focus();
                                    } else {
                                        otherContainer.style.display = 'none';
                                    }
                                });
                            });
                        },
                        preConfirm: () => {
                            const activeBadge = Swal.getHtmlContainer().querySelector('.cancel-reason-badge.active');
                            if (!activeBadge) {
                                Swal.showValidationMessage('Please select a reason');
                                return false;
                            }
                            const reason = activeBadge.dataset.reason;
                            const comment = Swal.getHtmlContainer().querySelector('#cancel-comment').value;
                            return { reason, comment };
                        }
                    });

                    if (!result) {
                        restoreBtn();
                        return;
                    }

                    const { reason, comment } = result;

                    // --- STEP 2: Penalty Check & Final Confirmation ---
                    let checkUrl = `{{ url('customer/booking') }}/${bookingId}/check-cancellation?reason=${encodeURIComponent(reason)}`;
                    
                    try {
                        let response = await fetch(checkUrl, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        
                        if (!response.ok) throw new Error('Network response was not ok');
                        
                        let data = await response.json();
                        
                        let confirmed = false;
                        if (data.is_free === false && data.penalty_amount > 0) {
                            const result = await Swal.fire({
                                title: 'Warning!',
                                html: `Free cancellation is possible only before 1 hour. If you cancel now then <b>${data.penalty_amount} Tk</b> penalty will be deducted from your next trip payment.`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#ef4444',
                                cancelButtonColor: '#6b7280',
                                confirmButtonText: 'Yes, cancel it'
                            });
                            confirmed = result.isConfirmed;
                        } else {
                            const result = await Swal.fire({
                                title: 'Are you sure?',
                                text: 'Do you want to cancel this booking?',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonColor: '#ef4444',
                                cancelButtonColor: '#6b7280',
                                confirmButtonText: 'Yes, cancel'
                            });
                            confirmed = result.isConfirmed;
                        }

                        if (confirmed) {
                            form.setAttribute('data-submitting', 'true');
                            
                            // Prepare form data with reason and comment
                            const formData = new FormData(form);
                            formData.append('cancellation_reason', reason);
                            formData.append('cancellation_comment', comment);

                            // Perform the actual cancellation via AJAX
                            try {
                                let cancelResp = await fetch(form.action, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    body: formData
                                });
                                
                                let cancelData = await cancelResp.json();
                                if (cancelData.success && cancelData.redirect) {
                                    window.location.href = cancelData.redirect;
                                } else {
                                    const errorMsg = cancelData.message || 'Could not cancel booking. Please try again or contact support.';
                                    Swal.fire('Error', errorMsg, 'error');
                                    restoreBtn();
                                }
                            } catch (e) {
                                console.error('Cancellation submission error:', e);
                                // Fallback: try to add hidden inputs to form and submit normally
                                const reasonInput = document.createElement('input');
                                reasonInput.type = 'hidden';
                                reasonInput.name = 'cancellation_reason';
                                reasonInput.value = reason;
                                form.appendChild(reasonInput);
                                
                                const commentInput = document.createElement('input');
                                commentInput.type = 'hidden';
                                commentInput.name = 'cancellation_comment';
                                commentInput.value = comment;
                                form.appendChild(commentInput);
                                
                                form.submit();
                            }
                        } else {
                            restoreBtn();
                        }
                    } catch (err) {
                        console.error('Cancellation check error:', err);
                        const result = await Swal.fire({
                            title: 'Cancel Booking?',
                            text: 'Are you sure you want to cancel this booking?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, cancel'
                        });
                        
                        if (result.isConfirmed) {
                            form.setAttribute('data-submitting', 'true');
                            
                            const reasonInput = document.createElement('input');
                            reasonInput.type = 'hidden';
                            reasonInput.name = 'cancellation_reason';
                            reasonInput.value = reason;
                            form.appendChild(reasonInput);
                            
                            const commentInput = document.createElement('input');
                            commentInput.type = 'hidden';
                            commentInput.name = 'cancellation_comment';
                            commentInput.value = comment;
                            form.appendChild(commentInput);
                            
                            form.submit();
                        } else {
                            restoreBtn();
                        }
                    }
                });
            });
        });
    </script>
    <style>
        /* Mobile-specific header behavior */
        .header-logo {
            display: none;
        }

        .mobile-header-text {
            display: none;
        }

        .page-mobile-title {
            display: none;
        }

        .desktop-only {
            display: block;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        @media (max-width: 768px) {
            .header-logo {
                display: block;
            }

            .desktop-only {
                display: none !important;
            }

            .mobile-header-text {
                display: block;
            }

            .page-mobile-title {
                display: block;
                padding: 12px 16px;
                border-bottom: none;
                background: transparent;
            }

            /* Ensure header shows logo left and actions right on mobile */
            .app-header .header-content {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                gap: 12px;
            }

            .header-logo a img {
                height: 36px;
                display: block;
            }

            .header-actions {
                margin-left: auto;
                display: flex;
                gap: 0.75rem;
                align-items: center;
            }

            /* Security card on mobile: title left, action centered below */
            #securityCard .profile-section-title {
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 6px;
            }

            #securityCard .profile-section-title>div:last-child {
                width: 100% !important;
                text-align: center !important;
                margin-top: 8px !important;
            }

            /* hide header edit button on mobile and show mobile edit inline */
            #profileEditBtn {
                display: inline-flex;
            }

            .mobile-edit-wrapper {
                display: none;
            }

            /* Profile stats: show two columns on mobile so items form two rows and fit smaller screens */
            .stats-grid-profile {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
                align-items: start;
            }

            .stat-item {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.4rem 0;
            }

            .stat-item .stat-item-icon {
                width: 36px;
                height: 36px;
                min-width: 36px;
                border-radius: 8px;
            }

            .stat-item .stat-item-content p:first-child {
                margin: 0;
                font-size: 0.85rem;
                color: var(--muted-foreground);
            }

            .stat-item .stat-item-content p:last-child {
                margin: 0;
                font-size: 1rem;
                font-weight: 700;
            }

            /* mobile edit button visibility */
            #profileEditBtn {
                display: none !important;
            }

            .mobile-edit-wrapper {
                display: block !important;
                text-align: center;
            }

            .mobile-edit-wrapper button {
                margin: 0 auto;
            }

            /* Bottom tab active styling */
            .bottom-nav .nav-item {
                padding: 8px 12px;
                border-radius: 10px;
                color: #000;
                text-decoration: none;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
            }

            .bottom-nav .nav-item svg {
                stroke: currentColor;
                fill: none;
            }

            .bottom-nav .nav-item.active {
                background: var(--primary);
                color: #ffffff;
            }

            .bottom-nav .nav-item.active svg {
                stroke: #ffffff;
                fill: #ffffff;
            }
        }

        /* Smoothly hide header when active trip drawer is fullscreen */
        .app-header {
            transition: transform 240ms ease, opacity 240ms ease;
        }

        body.drawer-fullscreen .app-header {
            transform: translateY(-100%);
            opacity: 0;
        }
    </style>
    @stack('head')
</head>

<body>
    @php
        use Illuminate\Support\Facades\Auth;
        use App\Models\Booking;
        $hasActiveBooking = false;
        if (Auth::check()) {
            // Hide "New Booking" when there is any booking with payment pending
            // and status in pending/accepted/picked_up/in_progress/completed (or legacy 'complete'),
            // and not cancelled.
            $statuses = ['in_progress', 'completed', 'complete'];
            $hasActiveBooking = Booking::where('user_id', Auth::id())
                ->whereIn('booking_status', $statuses)
                ->where(function ($q) {
                    $q->whereNull('payment_status')->orWhere('payment_status', 'pending');
                })
                ->whereNull('cancelled_at')
                ->exists();
        }
    @endphp
    @unless(View::hasSection('hideHeader'))
        @include('customer.layouts.header')
    @endunless

    {{-- Mobile: show title/subtitle below header in content area; hide on larger screens.
    Render only on profile page. --}}
    @if(View::hasSection('headerTitle') || isset($headerTitle))
        <div class="mobile-header-text"
            style="display:none;padding:12px 16px;border-bottom:1px solid var(--border);background:transparent;">
            @if(View::hasSection('headerTitle'))
                <h1 style="margin:0;font-size:1.25rem;font-weight:700;">@yield('headerTitle')</h1>
            @elseif(isset($headerTitle))
                <h1 style="margin:0;font-size:1.25rem;font-weight:700;">{{ $headerTitle }}</h1>
            @endif
            @if(View::hasSection('headerSubtitle'))
                <p style="margin:6px 0 0;color:var(--muted-foreground);font-size:0.95rem;">@yield('headerSubtitle')</p>
            @elseif(isset($headerSubtitle) && $headerSubtitle)
                <p style="margin:6px 0 0;color:var(--muted-foreground);font-size:0.95rem;">{{ $headerSubtitle }}</p>
            @endif
        </div>
    @endif

    <main class="container" role="main" style="padding-bottom:120px;">
        @yield('content')
    </main>

    @unless(View::hasSection('hideBottomTabs'))
        @include('customer.layouts.active_trip_bar')
        @include('customer.layouts.bottom_tabs')
    @endunless
    {{-- Toast container --}}
    <div id="toast-container"
        style="position:fixed;top:18px;right:18px;z-index:1400;display:flex;flex-direction:column;gap:8px;pointer-events:none;">
    </div>

    @stack('scripts')
    <script>
        // Measure bottom nav height and expose as CSS var for precise positioning
        function setBottomNavHeightVar() {
            const nav = document.querySelector('.bottom-nav');
            if (!nav) return;
            const h = nav.offsetHeight || 0;
            document.documentElement.style.setProperty('--bottom-nav-h', h + 'px');
        }
        document.addEventListener('DOMContentLoaded', setBottomNavHeightVar);
        window.addEventListener('resize', setBottomNavHeightVar);
        window.addEventListener('orientationchange', setBottomNavHeightVar);
        // Try again after fonts/images load as dimensions may change
        window.addEventListener('load', setBottomNavHeightVar);
        function showToast(type, message, timeout = 4000) {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'toast ' + (type === 'success' ? 'toast-success' : 'toast-error');
            toast.style.pointerEvents = 'auto';
            toast.style.minWidth = '220px';
            toast.style.maxWidth = '320px';
            toast.style.padding = '10px 14px';
            toast.style.borderRadius = '8px';
            toast.style.boxShadow = '0 6px 18px rgba(16,24,40,0.12)';
            toast.style.background = type === 'success' ? '#ecfdf5' : '#fff1f2';
            toast.style.color = type === 'success' ? '#065f46' : '#991b1b';
            toast.style.fontSize = '0.95rem';
            toast.style.display = 'flex';
            toast.style.alignItems = 'center';
            toast.style.gap = '10px';

            const icon = document.createElement('div');
            icon.innerHTML = type === 'success' ? '&#10003;' : '&#9888;';
            icon.style.fontWeight = '700';
            icon.style.width = '22px';
            icon.style.textAlign = 'center';
            toast.appendChild(icon);

            const text = document.createElement('div');
            text.innerText = message;
            toast.appendChild(text);

            const closeBtn = document.createElement('button');
            closeBtn.innerHTML = '&#10005;';
            closeBtn.style.marginLeft = '8px';
            closeBtn.style.background = 'transparent';
            closeBtn.style.border = 'none';
            closeBtn.style.cursor = 'pointer';
            closeBtn.style.color = 'inherit';
            closeBtn.onclick = () => { toast.remove(); };
            toast.appendChild(closeBtn);

            container.appendChild(toast);
            setTimeout(() => {
                toast.style.transition = 'opacity 300ms ease, transform 300ms ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-6px)';
                setTimeout(() => toast.remove(), 350);
            }, timeout);
        }
        // Display server-side flashed messages if present
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                showToast('success', {!! json_encode(session('success')) !!});
            @endif
            @if(session('error'))
                showToast('error', {!! json_encode(session('error')) !!});
            @endif
            @if(session('warning'))
                showToast('error', {!! json_encode(session('warning')) !!});
            @endif
            @if(isset($errors) && $errors->any())
                @foreach($errors->all() as $error)
                    showToast('error', {!! json_encode($error) !!});
                @endforeach
            @endif
        });
    </script>
    @if(session('clear_local_storage'))
        <script>
            // Clear selected localStorage keys after successful login
            (function () {
                try {
                    // Clear entire localStorage as requested
                    localStorage.clear();
                    console.info('localStorage cleared after login');
                } catch (e) {
                    console.warn('Failed to clear localStorage after login', e);
                }
            })();
        </script>
    @endif
</body>

</html>