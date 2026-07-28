<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Driver Booking</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .confirmation-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        .success-header {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            text-align: center;
            padding: 40px 20px 10px;
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }
        .success-icon i {
            font-size: 40px;
        }
        .success-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .success-subtitle {
            font-size: 18px;
            opacity: 0.9;
        }
        .booking-id {
            margin-top: 8px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }
        .booking-details {
            padding: 40px;
        }
        .booking-id {
            text-align: center;
            margin-bottom: 40px;
        }
        .booking-id-value {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            font-family: 'Courier New', monospace;
            background: #f8f9fa;
            padding: 12px 20px;
            border-radius: 8px;
            border: 2px dashed #ddd;
            display: inline-block;
        }
        .cancellation-box {
            background: #fff5f5;
            border-left: 6px solid #dc2626;
            padding: 10px;
            border-radius: 6px;
            color: #7f1d1d;
            margin: 18px 0;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            font-size: 13px;
            line-height: 1.4;
        }
        .cancellation-box .icon {
            font-size: 18px;
            color: #dc2626;
            margin-top: 4px;
        }
        .cancellation-box .content {
            font-size: 13px;
            line-height: 1.4;
        }
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .detail-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 24px;
            border-left: 4px solid #667eea;
        }
        .detail-card h3 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-size: 14px;
            color: #666;
        }
        .detail-value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }
        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 20px auto;
            display: block;
            width: fit-content;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="success-title">Booking Confirmed!</h1>
            <p class="success-subtitle">Your driver booking has been successfully submitted</p>
            <div class="booking-id">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="booking-details">
            
            @if(!empty($cancellation) && !empty($cancellation->content))
                <div class="cancellation-box" role="region" aria-label="Cancellation policy">
                    <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="content">{!! $cancellation->content !!}</div>
                </div>
            @else
                <div class="cancellation-box" role="region" aria-label="Cancellation policy">
                    <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="content">
                        <p style="margin:0 0 8px 0">Free cancellation up to one hour before the scheduled time. Otherwise cancellation of <strong>100tk</strong> will apply to the block driver schedule.</p>
                        <p style="margin:0">Overtime rates are now <strong>3tk per minute</strong> and night charges are <strong>200tk</strong>.</p>
                    </div>
                </div>
            @endif
            <div class="details-grid">
                <div class="detail-card">
                    <h3><i class="fas fa-car"></i> Service Details</h3>
                    <div class="detail-item">
                        <span class="detail-label">Service Type</span>
                        <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $booking->service_type)) }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Pickup Time</span>
                        <span class="detail-value">{{ $booking->pickup_time }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Status</span>
                        <span id="booking-status-value" class="detail-value">{{ ucfirst($booking->booking_status) }}</span>
                    </div>
                </div>
                <div class="detail-card">
                    <h3><i class="fas fa-user"></i> Customer Details</h3>
                    <div class="detail-item">
                        <span class="detail-label">Name</span>
                        <span class="detail-value">{{ $booking->customer_name }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone</span>
                        <span class="detail-value">{{ $booking->customer_phone }}</span>
                    </div>
                </div>
            </div>
            <div class="booking-action-row" style="display:flex;justify-content:space-between;gap:12px;margin-top:18px;width:100%;align-items:center;">
                <form id="cancel-booking-form" method="POST" action="{{ Auth::check() ? route('customer.booking.cancel', ['id' => $booking->id]) : route('customer.booking.cancel.guest', ['id' => $booking->id]) }}" style="margin:0;width:50%;">
                    @csrf
                    @method('PATCH')
                    <button id="cancel-booking-btn" type="submit" class="btn" style="background:#fff;border:1px solid #e5e7eb;color:#dc2626;padding:10px 18px;border-radius:8px;font-weight:700;width:100%;box-sizing:border-box;margin:0;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="fas fa-times" style="margin-right:8px;"></i> Cancel
                    </button>
                </form>

                @php $isCancelled = strtolower($booking->booking_status) === 'cancelled'; @endphp
                <a id="reschedule-btn"
                   @if(!$isCancelled) href="{{ url('/booking') . '?edit=' . $booking->id }}" @endif
                   class="btn"
                   style="background:#0b3d91;color:#fff;padding:10px 18px;border-radius:8px;font-weight:700;width:50%;box-sizing:border-box;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;margin:0;{{ $isCancelled ? 'pointer-events:none;opacity:.45;filter:grayscale(0.3);' : '' }}">
                    <i class="fas fa-calendar-alt" style="margin-right:8px;"></i> Reschedule
                </a>
            </div>
            <div style="display:flex;justify-content:center;margin-top:18px;">
                <a id="track-btn" href="{{ route('customer.booking-details', ['id' => $booking->id]) }}" class="btn"
                   style="background:#28a745;color:#fff;padding:12px 28px;border-radius:12px;min-width:180px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">
                    <i class="fas fa-map-marker-alt" style="margin-right:8px"></i> Track booking
                </a>
            </div>
        </div>
    </div>
    <div id="toast-container" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;"></div>
    <script>
        function showToast(title, description, type='success') {
            const c = document.getElementById('toast-container');
            const t = document.createElement('div');
            t.style.padding='14px 18px';
            t.style.borderRadius='10px';
            t.style.minWidth='260px';
            t.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)';
            t.style.background= type==='error' ? '#fee2e2' : '#ecfdf5';
            t.style.border='1px solid ' + (type==='error' ? '#dc2626' : '#059669');
            t.style.color= type==='error' ? '#7f1d1d' : '#065f46';
            t.innerHTML = `<strong style="display:block;margin-bottom:4px;font-size:15px;">${title}</strong><span style="font-size:13px;line-height:1.4;">${description}</span>`;
            c.appendChild(t);
            setTimeout(()=>{ t.style.opacity='0'; t.style.transition='opacity .4s'; setTimeout(()=>t.remove(), 400); }, 4000);
        }

        const cancelForm = document.getElementById('cancel-booking-form');
        if (cancelForm) {
            cancelForm.addEventListener('submit', function(e){
                e.preventDefault();
                const btn = document.getElementById('cancel-booking-btn');
                if (btn.disabled) return;
                btn.disabled = true;
                btn.style.opacity = '.7';
                const formData = new FormData(cancelForm);
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token');
                fetch(cancelForm.action, {
                    method: 'PATCH',
                    headers: { 'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': csrf },
                    body: formData,
                    credentials: 'same-origin'
                }).then(async resp => {
                    const ct = resp.headers.get('content-type');
                    let data = null;
                    if (ct && ct.includes('application/json')) { try{ data = await resp.json(); }catch(_){} }
                        if (resp.ok && data && data.success) {
                        const statusEl = document.getElementById('booking-status-value');
                        if (statusEl) statusEl.textContent = 'Cancelled';
                        showToast('Booking Cancelled', 'This booking has been cancelled.', 'error');
                        btn.textContent = 'Cancelled';
                        btn.style.background = '#fff5f5';
                        btn.style.color = '#dc2626';
                            // Disable reschedule button
                            const res = document.getElementById('reschedule-btn');
                            if (res) {
                                res.removeAttribute('href');
                                res.style.pointerEvents = 'none';
                                res.style.opacity = '.45';
                                res.style.filter = 'grayscale(0.3)';
                                res.setAttribute('aria-disabled','true');
                                res.title = 'Cannot reschedule a cancelled booking';
                            }
                    } else {
                        const statusEl = document.getElementById('booking-status-value');
                        if (data && data.status) {
                            if (statusEl) statusEl.textContent = data.status.charAt(0).toUpperCase()+data.status.slice(1);
                        }
                        let message = 'Unable to cancel booking.';
                        if (data) {
                            if (data.error === 'login_required') message = 'Please login to cancel this booking.';
                            else if (data.error === 'not_cancellable') message = 'This booking can no longer be cancelled.';
                            else if (data.message) message = data.message;
                        }
                        showToast('Cancellation Failed', message, 'error');
                        btn.disabled = false;
                        btn.style.opacity = '1';
                    }
                }).catch(err => {
                    showToast('Network Error', 'Please try again.', 'error');
                    btn.disabled = false;
                    btn.style.opacity = '1';
                });
            });
        }
    </script>
</body>
</html>


