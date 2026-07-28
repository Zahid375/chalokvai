@extends('customer.layouts.main')

@section('hideBottomTabs')@endsection
@section('hideHeader')@endsection

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Preload the main banner for lightning speed --}}
    <link rel="preload" as="image" href="{{ asset('assets/website/bangladeshi_driver_hero.png') }}" type="image/png" fetchpriority="high">
    <style>
        .auth-page {
            font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #fff;
            color: #333;
            min-height: calc(100vh - 0px);
            display: flex;
            flex-direction: column;
        }

        .auth-container {
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 0px);
            width: 100%;
        }

        @media(min-width:1024px) {
            .auth-container {
                flex-direction: row;
            }
        }

        .auth-mobile-banner {
            display: block;
            height: 220px;
            overflow: hidden;
        }

        @media(min-width:1024px) {
            .auth-mobile-banner {
                display: none;
            }
        }

        .auth-login {
            width: 100%;
            padding: 24px 24px 0 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media(min-width:1024px) {
            .auth-login {
                width: 45%;
                padding: 64px;
            }
        }

        .auth-content {
            max-width: 420px;
            width: 100%;
        }

        .auth-header h1 {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .auth-header p {
            color: #737373;
            margin: 0 0 16px 0;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .input-text {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d9d9d9;
            border-radius: 12px;
            font-size: 16px;
        }

        .input-text:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.12);
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: #f97316;
            color: #fff;
            border: none;
        }

        .error-text {
            color: #b91c1c;
            font-size: 0.95rem;
            margin-top: 6px;
        }

        .auth-banner {
            display: none;
        }

        @media(min-width:1024px) {
            .auth-banner {
                display: block;
                width: 55%;
                display: flex;
                align-items: stretch;
                justify-content: center;
            }

            /* Ensure picture and image fully cover banner area without gaps */
            .auth-banner picture {
                display: block;
                width: 100%;
                height: 100vh;
            }

            .auth-banner img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .auth-container {
            min-height: 100vh;
        }

        .auth-page,
        .auth-container,
        .auth-login,
        .auth-content {
            box-sizing: border-box;
        }

        .auth-page {
            padding-bottom: 0 !important;
        }

        .auth-login {
            padding-bottom: 0 !important;
        }

        main.container {
            max-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin: 0 !important;
            padding-bottom: 0 !important;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #111;
            text-decoration: none;
        }

        .back-link svg {
            display: block;
        }

        /* OTP inputs styling */
        .otp-group {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .otp-input {
            width: 48px;
            height: 52px;
            text-align: center;
            border: 1px solid #d9d9d9;
            border-radius: 12px;
            font-size: 20px;
        }

        .otp-input:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.12);
        }

        /* Mobile banner: show the upper part (driver face + wheel) */
        .auth-mobile-banner img {
            object-position: top center;
            display: block;
        }

        .debug-otp {
            margin-top: 10px;
            padding: 8px 12px;
            background: #fef3c7;
            border: 1px dashed #f59e0b;
            border-radius: 8px;
            display: inline-block;
            font-size: 0.9rem;
            color: #92400e;
        }

        .otp-highlight {
            font-weight: 700;
            color: #b45309;
            margin-left: 4px;
        }
    </style>
@endpush

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-mobile-banner">
                <img src="{{ asset('assets/website/bangladeshi_driver_hero.png') }}" alt="banner"
                    style="width:100%;height:100%;object-fit:cover;" fetchpriority="high">
            </div>

            <div class="auth-login">
                <div class="auth-content">
                    <div class="auth-header">
                        <h1>Verify OTP</h1>
                        <p>We’ve sent a code to your mobile number.</p>
                        @if(!app()->isProduction() && config('app.debug') && isset($prefillCode) && $prefillCode)
                            <div class="debug-otp">
                                <span>Your OTP is</span>
                                <span class="otp-highlight" id="debugOtpValue">{{ $prefillCode }}</span>
                            </div>
                        @endif
                    </div>

                    @if ($errors->any())
                        <div class="error-text" style="margin-bottom:10px;">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form id="otpVerifyForm" method="POST"
                        action="{{ isset($action) ? $action : route('customer.login.verify.post') }}" novalidate>
                        @csrf
                        <input type="hidden" name="destination" value="{{ $phone ?? '' }}">
                        <div class="form-group">
                            <label class="form-label" for="otp_0">Enter OTP</label>
                            <div class="otp-group" id="otpGroup">
                                <input class="otp-input" id="otp_0" type="text" inputmode="numeric" pattern="[0-9]*"
                                    maxlength="1" autocomplete="one-time-code" aria-label="OTP digit 1">
                                <input class="otp-input" id="otp_1" type="text" inputmode="numeric" pattern="[0-9]*"
                                    maxlength="1" aria-label="OTP digit 2">
                                <input class="otp-input" id="otp_2" type="text" inputmode="numeric" pattern="[0-9]*"
                                    maxlength="1" aria-label="OTP digit 3">
                                <input class="otp-input" id="otp_3" type="text" inputmode="numeric" pattern="[0-9]*"
                                    maxlength="1" aria-label="OTP digit 4">
                                <input class="otp-input" id="otp_4" type="text" inputmode="numeric" pattern="[0-9]*"
                                    maxlength="1" aria-label="OTP digit 5">
                                <input class="otp-input" id="otp_5" type="text" inputmode="numeric" pattern="[0-9]*"
                                    maxlength="1" aria-label="OTP digit 6">
                            </div>
                            <input type="hidden" name="code" id="otp_code_hidden">
                            <div id="otpInlineError" class="error-text" style="display:none;"></div>
                        </div>
                        <button class="btn btn-primary" type="submit">Verify</button>
                    </form>

                    <div style="margin-top:12px; text-align:center;">
                        <button id="resendBtn" class="btn"
                            style="background:#fff;border:2px solid #d9d9d9;color:#111;width:auto;padding:8px 14px;border-radius:10px;">Resend
                            code</button>
                        <span id="cooldownText" style="margin-left:8px;color:#737373;display:none;">Resend in <span
                                id="cooldownSec">60</span>s</span>
                        <div id="resendMsg" class="error-text" style="display:none;margin-top:8px;"></div>
                    </div>

                    <script>
                        (function () {
                            const btn = document.getElementById('resendBtn');
                            const cdText = document.getElementById('cooldownText');
                            const cdSec = document.getElementById('cooldownSec');
                            const msg = document.getElementById('resendMsg');

                            let cooldown = 0;
                            let timer = null;

                            function startCooldown(seconds) {
                                cooldown = seconds;
                                cdSec.textContent = String(cooldown);
                                cdText.style.display = 'inline';
                                btn.disabled = true;
                                timer = setInterval(() => {
                                    cooldown -= 1;
                                    cdSec.textContent = String(Math.max(0, cooldown));
                                    if (cooldown <= 0) {
                                        clearInterval(timer);
                                        btn.disabled = false;
                                        cdText.style.display = 'none';
                                    }
                                }, 1000);
                            }

                            function jsonPost(url) {
                                return fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    credentials: 'same-origin',
                                    body: JSON.stringify({})
                                }).then(r => r.json().then(j => ({ ok: r.ok, status: r.status, body: j })));
                            }

                            btn.addEventListener('click', function () {
                                msg.style.display = 'none';
                                jsonPost("{{ route('customer.resend-otp') }}").then(res => {
                                    if (res.ok && res.body && res.body.ok) {
                                        if (typeof showToast === 'function') {
                                            showToast('success', res.body.message || 'OTP resent successfully');
                                        }
                                        startCooldown(60);
                                        // If not in production and debug mode is on, server may return the latest code to prefill
                                        @if(!app()->isProduction() && config('app.debug'))
                                            const code = res.body.code;
                                            if (code && typeof code === 'string') {
                                                const debugVal = document.getElementById('debugOtpValue');
                                                if (debugVal) debugVal.textContent = code;

                                                const inputs = Array.from(document.querySelectorAll('.otp-input'));
                                                const hidden = document.getElementById('otp_code_hidden');
                                                const digits = code.replace(/\D/g, '').slice(0, inputs.length).split('');
                                                inputs.forEach((el, i) => { el.value = digits[i] || ''; });
                                                hidden.value = digits.join('');
                                            }
                                        @endif
                                                } else {
                                        // Show throttle or error
                                        let text = res.body?.message || 'Unable to resend code';
                                        if (res.status === 429) text = 'Too many requests. Please wait a moment.';
                                        if (typeof showToast === 'function') {
                                            showToast('error', text);
                                        }
                                        msg.textContent = text;
                                        msg.style.display = 'block';
                                    }
                                }).catch((err) => {
                                    console.error('OTP Resend Error:', err);
                                    const errorMsg = 'Network error';
                                    if (typeof showToast === 'function') {
                                        showToast('error', errorMsg);
                                    }
                                    msg.textContent = errorMsg;
                                    msg.style.display = 'block';
                                });
                            });

                            // initial cooldown optional
                            startCooldown(60);
                        })();
                    </script>

                    <script>
                        (function () {
                            const inputs = Array.from(document.querySelectorAll('.otp-input'));
                            const hidden = document.getElementById('otp_code_hidden');
                            const form = document.getElementById('otpVerifyForm');
                            const inlineError = document.getElementById('otpInlineError');

                            function setError(msg) { inlineError.textContent = msg; inlineError.style.display = 'block'; }
                            function clearError() { inlineError.textContent = ''; inlineError.style.display = 'none'; }

                            inputs.forEach((el, idx) => {
                                el.addEventListener('input', (e) => {
                                    const v = e.target.value.replace(/\D/g, '').slice(0, 1);
                                    e.target.value = v;
                                    clearError();
                                    if (v && idx < inputs.length - 1) {
                                        inputs[idx + 1].focus();
                                    }
                                });
                                el.addEventListener('keydown', (e) => {
                                    if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                                        inputs[idx - 1].focus();
                                        inputs[idx - 1].value = '';
                                    }
                                    if (e.key === 'ArrowLeft' && idx > 0) { inputs[idx - 1].focus(); }
                                    if (e.key === 'ArrowRight' && idx < inputs.length - 1) { inputs[idx + 1].focus(); }
                                });
                            });

                            // Paste support: allow pasting full code
                            document.getElementById('otpGroup').addEventListener('paste', (e) => {
                                const text = (e.clipboardData || window.clipboardData).getData('text');
                                const digits = (text || '').replace(/\D/g, '').slice(0, inputs.length).split('');
                                if (!digits.length) return;
                                e.preventDefault();
                                inputs.forEach((el, i) => { el.value = digits[i] || ''; });
                                const last = digits.length - 1;
                                if (last >= 0) inputs[Math.min(last, inputs.length - 1)].focus();
                            });

                            form.addEventListener('submit', (e) => {
                                const code = inputs.map(el => el.value).join('');
                                if (code.length !== inputs.length) {
                                    e.preventDefault();
                                    setError('Please enter the 6-digit code.');
                                    return;
                                }
                                hidden.value = code;
                            });

                            // Auto-focus first input on load
                            // Prefill when not in production and debug mode is on
                            @if(!app()->isProduction() && config('app.debug'))
                                (function () {
                                    const prefill = @json(isset($prefillCode) && $prefillCode ? $prefillCode : null);
                                    if (prefill && typeof prefill === 'string') {
                                        const digits = prefill.replace(/\D/g, '').slice(0, inputs.length).split('');
                                        inputs.forEach((el, i) => { el.value = digits[i] || ''; });
                                        hidden.value = digits.join('');
                                    }
                                })();
                            @endif

                                            if (inputs[0]) inputs[0].focus();
                        })();
                    </script>

                    <div style="margin-top:12px; text-align:center;">
                        <a class="back-link" href="{{ route('customer.login') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true">
                                <path d="M15 18L9 12L15 6" stroke="#111" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <span>Change mobile number</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="auth-banner">
                <img src="{{ asset('assets/website/bangladeshi_driver_hero.png') }}" alt="banner" fetchpriority="high">
            </div>
        </div>
    </div>
@endsection