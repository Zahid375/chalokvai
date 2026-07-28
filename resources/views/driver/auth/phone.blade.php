<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Enter Phone - Driver Sign In</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px
        }

        .card {
            background: #fff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(2, 6, 23, .08);
            max-width: 420px;
            width: 100%;
            text-align: center
        }

        .back {
            display: block;
            text-align: left;
            margin-bottom: 12px;
            color: #374151;
            text-decoration: none
        }

        .label {
            font-weight: 600;
            margin-bottom: 8px;
            text-align: left
        }

        .input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-bottom: 12px
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600
        }

        .btn-primary {
            background: linear-gradient(90deg, #06b6d4, #3b82f6);
            color: #fff
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="card">
            <a href="{{ route('driver.login') }}" class="back">&larr; Back</a>
            @php $social = session('social_oauth'); @endphp
            @if ($social)
                <div
                    style="background:#f1f5f9;padding:10px;border-radius:8px;margin-bottom:12px;color:#0f172a;font-size:13px">
                    Signing in with Google as <strong>{{ $social['email'] ?? '' }}</strong>. Enter your phone to continue
                    and link this account.
                </div>
            @endif
            <h2>Sign in with phone</h2>
            <p style="color:#6b7280">Enter your phone number to receive a verification code</p>

            <div style="margin-top:16px;text-align:left">
                <label class="label">Phone number</label>
                <input id="phoneInput" class="input" type="tel" placeholder="01XXXXXXXXX" maxlength="15">
                <div id="phoneError" style="color:#dc2626;font-size:13px;min-height:18px"></div>
            </div>

            <div style="margin-top:12px">
                <button id="continueBtn" class="btn btn-primary">Continue</button>
            </div>
        </div>
    </div>

    <div id="toast-container"
        style="position:fixed;top:18px;right:18px;z-index:1400;display:flex;flex-direction:column;gap:8px;pointer-events:none;">
    </div>

    <script>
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
            toast.style.fontFamily = 'sans-serif';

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

        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        document.getElementById('continueBtn').addEventListener('click', function () {
            const phoneEl = document.getElementById('phoneInput');
            const phone = phoneEl.value.trim();
            const errEl = document.getElementById('phoneError'); errEl.textContent = '';
            if (!phone || !/^[0-9]{10,15}$/.test(phone)) { errEl.textContent = 'Enter a valid phone number (10-15 digits)'; phoneEl.focus(); return; }

            this.disabled = true; this.textContent = 'Sending...';
            fetch('{{ route('driver.send-otp') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ phone })
            }).then(r => r.json()).then(data => {
                if (data.ok) {
                    showToast('success', data.message || 'OTP sent successfully');
                    // Prefill stored in session by the server; redirect to verify page without query params
                    setTimeout(() => {
                        window.location.href = '{{ route('driver.login.verify') }}';
                    }, 1000);
                } else {
                    const errorMsg = data.message || 'Failed to send OTP';
                    showToast('error', errorMsg);
                    errEl.textContent = errorMsg;
                }
            }).catch(e => {
                console.error(e);
                const errorMsg = 'Failed to send OTP';
                showToast('error', errorMsg);
                errEl.textContent = errorMsg;
            }).finally(() => { this.disabled = false; this.textContent = 'Continue'; });
        });
    </script>
</body>

</html>

<script>
    const form = document.getElementById('phoneForm');
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const phone = document.getElementById('phone').value.replace(/\D+/g, '');
        fetch('{{ route('driver.send-otp') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ phone })
        }).then(r => r.json()).then(data => {
            if (data.success) {
                // redirect to verify page where OTP is entered
                window.location.href = '{{ route('driver.login.verify') }}';
            } else {
                alert(data.message || 'Could not send OTP');
            }
        }).catch(e => { console.error(e); alert('Failed to send OTP'); });
    });
</script>
</body>

</html>