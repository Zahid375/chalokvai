<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> Driver Login - Chalok Vai</title>
    <link rel="preload" as="image" href="{{ asset('assets/website/bangladeshi_driver_hero.png') }}" type="image/png" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #fff;
            color: #333;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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

        .auth-mobile-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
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
            font-size: 22px;
            font-weight: 700;
            color: #111;
            margin: 0 0 6px 0;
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
            font-family: 'Poppins', sans-serif;
        }

        .otp-input:focus {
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
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #f97316;
            color: #fff;
            border: none;
        }

        .btn-primary:hover {
            background: #ea580c;
        }

        .btn-primary:disabled {
            background: #fdba74;
            cursor: not-allowed;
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

            .auth-banner img {
                width: 100%;
                height: 100vh;
                object-fit: cover;
                display: block;
            }
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #111;
            text-decoration: none;
            font-size: 14px;
            margin-top: 12px;
        }

        .back-link:hover {
            color: #f97316;
        }

        .back-link svg {
            display: block;
        }

        .resend-section {
            margin-top: 12px;
            text-align: center;
        }

        .btn-resend {
            background: #fff;
            border: 2px solid #d9d9d9;
            color: #111;
            width: auto;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 14px;
        }

        .btn-resend:hover {
            border-color: #a3a3a3;
        }

        .btn-resend:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .cooldown-text {
            margin-left: 8px;
            color: #737373;
            font-size: 14px;
        }

        .debug-otp {
            background: linear-gradient(90deg, #fef3c7, #fde68a);
            padding: 8px 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            text-align: center;
            font-size: 14px;
        }

        .otp-highlight {
            font-weight: 700;
            color: #b45309;
            margin-left: 6px;
        }
    </style>
</head>

<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-mobile-banner">
                <img src="{{ asset('assets/website/bangladeshi_driver_hero.png') }}" alt="Driver Login Banner">
            </div>

            <div class="auth-login">
                <div class="auth-content">
                    <div class="auth-header">
                        <h1 data-i18n="title_verify">Verify your phone</h1>
                        <p data-i18n="text_code_sent_to">We've sent a code to your mobile number <strong
                                id="sentPhone">{{ $phone ?? '' }}</strong></p>
                    </div>

                    @if(!app()->isProduction() && config('app.debug') && isset($otp) && $otp)
                        <div class="debug-otp">
                            <span data-i18n="text_your_otp_is">Your OTP is</span>
                            <span class="otp-highlight" id="debugOtpValue">{{ $otp }}</span>
                        </div>
                    @endif

                    <form id="otpVerifyForm" novalidate>
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="otp_0" data-i18n="label_enter_otp">Enter OTP</label>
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
                            <div id="otpError" class="error-text" style="display:none;"></div>
                        </div>
                        <button class="btn btn-primary" type="submit" data-i18n="btn_verify_login">Verify &
                            Login</button>
                    </form>

                    <div class="resend-section">
                        <button id="resendBtn" class="btn btn-resend" data-i18n="btn_resend_code">Resend code</button>
                        <span id="cooldownText" class="cooldown-text" style="display:none;">
                            <span data-i18n="text_resend_in">Resend in</span> <span id="cooldownSec">60</span>s
                        </span>
                        <div id="resendMsg" class="error-text" style="display:none;margin-top:8px;"></div>
                    </div>

                    <div style="text-align:center;">
                        <a class="back-link" href="{{ route('driver.login') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M15 18L9 12L15 6" stroke="#111" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <span data-i18n="link_change_number">Change mobile number</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="auth-banner">
                <img src="{{ asset('assets/website/bangladeshi_driver_hero.png') }}" alt="Driver Login Banner">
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
        const phone = '{{ $phone ?? '' }}';
        const otpParam = '{{ (!app()->isProduction() && config('app.debug')) ? ($otp ?? '') : '' }}';

        // Redirect if no phone in session
        if (!phone) {
            window.location.href = '{{ route('driver.login') }}';
        }

        // Translations
        const translations = {
            en: {
                title_verify: "Verify your phone",
                text_code_sent_to: "We've sent a code to your mobile number",
                text_your_otp_is: "Your OTP is",
                label_enter_otp: "Enter OTP",
                btn_verify_login: "Verify & Login",
                btn_resend_code: "Resend code",
                text_resend_in: "Resend in",
                link_change_number: "Change mobile number",
                error_invalid_otp: "Please enter the 6-digit code",
                error_failed: "Verification failed",
                btn_verifying: "Verifying...",
                error_expired: "Invalid or expired OTP"
            },
            bn: {
                title_verify: "আপনার ফোন যাচাই করুন",
                text_code_sent_to: "আমরা আপনার মোবাইল নম্বরে একটি কোড পাঠিয়েছি",
                text_your_otp_is: "আপনার OTP হল",
                label_enter_otp: "OTP দিন",
                btn_verify_login: "যাচাই করুন এবং লগইন করুন",
                btn_resend_code: "কোড পুনরায় পাঠান",
                text_resend_in: "পুনরায় পাঠান",
                link_change_number: "মোবাইল নম্বর পরিবর্তন করুন",
                error_invalid_otp: "৬-সংখ্যার কোড লিখুন",
                error_failed: "যাচাইকরণ ব্যর্থ হয়েছে",
                btn_verifying: "যাচাই করা হচ্ছে...",
                error_expired: "অবৈধ বা মেয়াদোত্তীর্ণ ওটিপি"
            }
        };

        function toBanglaDigits(str) {
            return str.toString().replace(/\d/g, d => "০১২৩৪৫৬৭৮৯"[d]);
        }

        function translatePage(lang) {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    el.textContent = translations[lang][key];
                }
            });

            // Update dynamic numbers
            const sentPhone = document.getElementById('sentPhone');
            const debugOtp = document.getElementById('debugOtpValue');

            if (lang === 'bn') {
                if (sentPhone && phone) sentPhone.textContent = toBanglaDigits(phone);
                if (debugOtp && otpParam) debugOtp.textContent = toBanglaDigits(otpParam);
            } else {
                if (sentPhone && phone) sentPhone.textContent = phone;
                if (debugOtp && otpParam) debugOtp.textContent = otpParam;
            }

            document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
        }

        // Initialize language (no switcher on this page, use saved preference)
        const savedLang = localStorage.getItem('selectedLang') || 'en';
        translatePage(savedLang);

        // OTP Input Logic
        const inputs = Array.from(document.querySelectorAll('.otp-input'));
        const form = document.getElementById('otpVerifyForm');
        const otpError = document.getElementById('otpError');

        function setError(msg) {
            otpError.textContent = msg;
            otpError.style.display = 'block';
        }

        function clearError() {
            otpError.textContent = '';
            otpError.style.display = 'none';
        }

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
                if (e.key === 'ArrowLeft' && idx > 0) {
                    inputs[idx - 1].focus();
                }
                if (e.key === 'ArrowRight' && idx < inputs.length - 1) {
                    inputs[idx + 1].focus();
                }
            });
        });

        // Paste support
        document.getElementById('otpGroup').addEventListener('paste', (e) => {
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const digits = (text || '').replace(/\D/g, '').slice(0, inputs.length).split('');
            if (!digits.length) return;
            e.preventDefault();
            inputs.forEach((el, i) => {
                el.value = digits[i] || '';
            });
            const last = digits.length - 1;
            if (last >= 0) inputs[Math.min(last, inputs.length - 1)].focus();
        });

        // Prefill if not in production and debug mode is on
        @if(!app()->isProduction() && config('app.debug'))
            if (otpParam) {
                const digits = otpParam.replace(/\D/g, '').slice(0, inputs.length).split('');
                inputs.forEach((el, i) => {
                    el.value = digits[i] || '';
                });
            }
        @endif

        // Form submission
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const code = inputs.map(el => el.value).join('');
            const currentLang = localStorage.getItem('selectedLang') || 'en';
            const t = translations[currentLang];

            if (code.length !== inputs.length) {
                setError(t.error_invalid_otp);
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = t.btn_verifying;

            fetch('{{ route('driver.verify-otp') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    phone: phone,
                    otp: code
                })
            }).then(r => r.json()).then(data => {
                if (data.ok) {
                    showToast('success', data.message || 'Login successful');
                    setTimeout(() => {
                        window.location.href = data.redirect_url || '{{ route('driver.dashboard') }}';
                    }, 1000);
                } else {
                    const errorMsg = data.message || t.error_expired;
                    showToast('error', errorMsg);
                    setError(errorMsg);
                }
            }).catch(e => {
                console.error(e);
                const errorMsg = t.error_failed;
                showToast('error', errorMsg);
                setError(errorMsg);
            }).finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = t.btn_verify_login;
            });
        });

        // Resend OTP Logic
        const resendBtn = document.getElementById('resendBtn');
        const cooldownText = document.getElementById('cooldownText');
        const cooldownSec = document.getElementById('cooldownSec');
        const resendMsg = document.getElementById('resendMsg');

        let cooldown = 0;
        let timer = null;

        function startCooldown(seconds) {
            cooldown = seconds;
            cooldownSec.textContent = String(cooldown);
            cooldownText.style.display = 'inline';
            resendBtn.disabled = true;
            timer = setInterval(() => {
                cooldown -= 1;
                cooldownSec.textContent = String(Math.max(0, cooldown));
                if (cooldown <= 0) {
                    clearInterval(timer);
                    resendBtn.disabled = false;
                    cooldownText.style.display = 'none';
                }
            }, 1000);
        }

        resendBtn.addEventListener('click', function () {
            resendMsg.style.display = 'none';

            fetch('{{ route('driver.send-otp') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    phone: phone
                })
            }).then(r => r.json()).then(data => {
                if (data.ok) {
                    showToast('success', data.message || 'OTP resent successfully');
                    startCooldown(60);
                    // If debug mode, prefill the new OTP
                    @if(!app()->isProduction() && config('app.debug'))
                        if (data.otp) {
                            const debugVal = document.getElementById('debugOtpValue');
                            if (debugVal) debugVal.textContent = data.otp;
                            const digits = data.otp.replace(/\D/g, '').slice(0, inputs.length).split('');
                            inputs.forEach((el, i) => {
                                el.value = digits[i] || '';
                            });
                        }
                    @endif
                } else {
                    const errorMsg = data.message || 'Unable to resend code';
                    showToast('error', errorMsg);
                    resendMsg.textContent = errorMsg;
                    resendMsg.style.display = 'block';
                }
            }).catch(() => {
                const errorMsg = 'Network error';
                showToast('error', errorMsg);
                resendMsg.textContent = errorMsg;
                resendMsg.style.display = 'block';
            });
        });

        // Initial cooldown
        startCooldown(60);

        // Auto-focus first input
        if (inputs[0]) inputs[0].focus();
    </script>
</body>

</html>