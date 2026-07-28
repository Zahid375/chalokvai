@extends('customer.layouts.main')

@section('hideBottomTabs')@endsection

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.pwa_tags')
    {{-- Preload the main banner for lightning speed --}}
    <link rel="preload" as="image" href="{{ asset('assets/customer/auth/banner.png') }}" type="image/png" fetchpriority="high">
    <style>
        /* Minimal isolated styles adapted from provided standalone design */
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

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-top: 1px solid #d9d9d9;
        }

        .divider span {
            padding: 0 16px;
            color: #737373;
            font-size: 14px;
        }

        /* Banner - do not stretch, keep aspect ratio and fit within viewport */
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

        /* ensure page/body have no extra margin/padding at bottom */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .auth-container {
            min-height: 100vh;
        }

        .footer-text {
            text-align: center;
            color: #737373;
            margin-top: 20px;
            font-size: 14px;
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: transparent;
            border: 2px solid #d9d9d9;
            color: #333;
            padding: 10px;
            border-radius: 12px;
            width: 100%;
        }

        .error-text {
            color: #b91c1c;
            font-size: 0.95rem;
            margin-top: 6px;
        }

        .auth-header {
            margin-bottom: 12px;
        }

        .auth-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #111;
            margin: 0 0 6px 0;
        }

        .agree-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 16px;
        }

        .agree-row input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #f97316;
            margin-top: 3px;
        }

        .agree-row label {
            color: #374151;
            font-size: 15px;
            line-height: 1.3;
        }

        .agree-row a {
            color: #111827;
            font-weight: 700;
            text-decoration: none;
        }

        /* ensure full width and no bottom padding for this page */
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

        /* Override parent main.container only for this page (styles injected on this view) */
        main.container {
            max-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin: 0 !important;
            padding-bottom: 0 !important;
        }

        /* Mobile banner: show the upper part (driver face + wheel) */
        .auth-mobile-banner img {
            object-position: top center;
            display: block;
        }

        .language-switch {
            position: absolute;
            top: 20px;
            left: 20px;

            display: flex;
            align-items: center;
            gap: 8px;
            color: #737373;
            font-size: 0.875rem;
            font-weight: 500;
            z-index: 10;
        }

        .language-switch span {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .language-switch span.active {
            color: #f97316;
            font-weight: 700;
        }

        .language-switch .divider {
            height: 12px;
            width: 1px;
            background: #d9d9d9;
            display: block;
            margin: 0 !important;
        }

        .divider::before,
        .divider::after {
            content: none;
        }
    </style>
@endpush

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <div class="language-switch">
                <span class="lang-option active" data-lang="en">EN</span>
                <span class="divider"></span>
                <span class="lang-option" data-lang="bn">BN</span>
            </div>

            <div class="auth-mobile-banner">
                <img src="{{ asset('assets/customer/auth/banner.png') }}" alt="banner"
                    style="width:100%;height:100%;object-fit:cover;" fetchpriority="high">
            </div>

            <div class="auth-login">
                <div class="auth-content">
                    @section('hideHeader')@endsection

                    <div class="auth-header">
                        <h1 data-i18n="login_welcome">Welcome to Chalok Vai</h1>
                        <p data-i18n="login_subtitle">Sign in to continue your journey</p>
                    </div>


                    <form id="mobileLoginForm" novalidate>
                        @csrf
                        <div class="form-group" id="phoneBlock">
                            <label class="form-label" for="phone" data-i18n="label_phone">Mobile number</label>
                            <input id="phone" name="phone" type="tel" class="input-text" placeholder="01XXXXXXXXX"
                                value="{{ old('phone') }}" data-i18n="placeholder_phone">
                            <div id="phoneError" class="error-text" style="display:none;"></div>
                        </div>

                        <div class="form-group" id="otpBlock" style="display:none;">
                            <label class="form-label" for="otp_code" data-i18n="label_otp">Enter OTP</label>
                            <input id="otp_code" name="otp_code" type="text" class="input-text" placeholder="6-digit code"
                                data-i18n="placeholder_otp">

                            <div id="otpError" class="error-text" style="display:none;"></div>
                        </div>

                        <button type="submit" id="sendOtpBtn" class="btn btn-primary" data-i18n="btn_signin">Sign
                            in</button>
                        <button type="button" id="verifyOtpBtn" class="btn btn-primary" style="display:none;margin-top:8px;"
                            data-i18n="btn_verify">Verify OTP</button>

                    </form>

                    <script>
                        (function () {
                            const sendBtn = document.getElementById('sendOtpBtn');
                            const verifyBtn = document.getElementById('verifyOtpBtn');
                            const phoneEl = document.getElementById('phone');
                            const otpEl = document.getElementById('otp_code');
                            const phoneError = document.getElementById('phoneError');
                            const otpError = document.getElementById('otpError');
                            const phoneBlock = document.getElementById('phoneBlock');
                            const otpBlock = document.getElementById('otpBlock');
                            const termsError = document.getElementById('termsError');

                            function jsonFetch(url, body) {
                                return fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    body: JSON.stringify(body),
                                    credentials: 'same-origin'
                                }).then(r => r.json().then(j => ({ ok: r.ok, status: r.status, body: j })));
                            }

                            // Hide terms error as soon as user checks the box (event delegation to avoid timing issues)
                            document.addEventListener('change', function (e) {
                                if (e.target && e.target.id === 'agreeTerms') {
                                    const termsErrorEl = document.getElementById('termsError');
                                    if (termsErrorEl) termsErrorEl.style.display = 'none';
                                }
                            });

                            // Prevent anchors inside the label from navigating or adding '#' to URL
                            document.addEventListener('click', function (e) {
                                if (e.target && e.target.matches('a.no-nav')) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                }
                            });

                            document.getElementById('mobileLoginForm').addEventListener('submit', function (e) {
                                e.preventDefault();
                                phoneError.style.display = 'none';
                                const termsErrorEl = document.getElementById('termsError');
                                if (termsErrorEl) termsErrorEl.style.display = 'none';
                                const phone = phoneEl.value.trim();
                                if (!phone) { phoneError.innerText = 'Please enter mobile number.'; phoneError.style.display = 'block'; return; }
                                const agreeTerms = document.getElementById('agreeTerms');
                                if (agreeTerms && !agreeTerms.checked) { if (termsErrorEl) { termsErrorEl.innerText = 'You must read and accept the Privacy Policy to proceed'; termsErrorEl.style.display = 'block'; } return; }
                                sendBtn.disabled = true;
                                sendBtn.innerText = 'Signing...';
                                jsonFetch("{{ route('customer.send-otp') }}", { phone: phone, phone_country: 'BD', accept_terms: true })
                                    .then(res => {
                                        sendBtn.disabled = false;
                                        sendBtn.innerText = 'Sign in';
                                        if (res.ok && res.body && res.body.ok) {
                                            if (typeof showToast === 'function') {
                                                showToast('success', res.body.message || 'OTP sent successfully');
                                            }
                                            // redirect to separate OTP verification page (phone kept in session)
                                            setTimeout(() => {
                                                window.location.href = "{{ route('customer.login.verify') }}";
                                            }, 1000);
                                        } else {
                                            // Prefer showing terms error if validation failed for accept_terms
                                            if (res.body?.errors?.accept_terms) {
                                                if (termsErrorEl) {
                                                    termsErrorEl.innerText = res.body.errors.accept_terms[0] || 'You must read and accept the Privacy Policy to proceed';
                                                    termsErrorEl.style.display = 'block';
                                                }
                                            } else if (res.body?.errors?.phone) {
                                                phoneError.innerText = res.body.errors.phone[0] || 'Enter a valid mobile number';
                                                phoneError.style.display = 'block';
                                            } else {
                                                const errorMsg = res.body?.message || 'Unable to send OTP';
                                                if (typeof showToast === 'function') {
                                                    showToast('error', errorMsg);
                                                }
                                                phoneError.innerText = errorMsg;
                                                phoneError.style.display = 'block';
                                            }
                                        }
                                    }).catch((err) => {
                                        console.error('OTP Send Error:', err);
                                        sendBtn.disabled = false;
                                        sendBtn.innerText = 'Sign in';
                                        const errorMsg = 'Network error, try again';
                                        if (typeof showToast === 'function') {
                                            showToast('error', errorMsg);
                                        }
                                        phoneError.innerText = errorMsg;
                                        phoneError.style.display = 'block';
                                    });
                            });
                            // OTP verification moved to separate page
                        })();
                    </script>

                    <div class="divider"><span data-i18n="text_or">Or</span></div>


                    <button type="button" class="btn-google"
                        onclick="window.location.href='{{ route('customer.login.google') }}'">
                        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><!-- Google G -->
                            <path fill="#EA4335"
                                d="M5.266 9.765C6.199 6.939 8.854 4.909 12 4.909c1.691 0 3.218.6 4.418 1.582L19.909 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65L5.266 9.765z" />
                            <path fill="#34A853"
                                d="M16.041 18.013c-1.089.704-2.474 1.078-4.04 1.078-3.134 0-5.781-2.014-6.723-4.823L1.237 17.335C3.193 21.294 7.265 24 12 24c2.933 0 5.735-1.043 7.834-3.001l-3.793-2.986z" />
                            <path fill="#4A90E2"
                                d="M19.834 20.999c2.195-2.048 3.621-5.096 3.621-8.999 0-.709-.11-1.473-.274-2.182L12 9.818v4.636L18.436 14.454c-.318 1.559-1.17 2.767-2.396 3.558l3.794 2.987z" />
                            <path fill="#FBBC05"
                                d="M5.277 14.268c-.238-.711-.367-1.474-.367-2.268 0-.782.125-1.534.357-2.237L1.24 6.65C.437 8.26 0 10.075 0 12c0 1.919.445 3.73 1.237 5.335l4.04-3.067z" />
                        </svg>
                        <span data-i18n="btn_google_signin">Sign in with Google</span>
                    </button>


                    <div id="agreeRow" class="agree-row" style="margin-top:10px;">
                        <input type="checkbox" id="agreeTerms">
                        <label for="agreeTerms"><span data-i18n="text_agree">I agree to the</span> <a
                                href="https://chalokvai.com/customer/terms/terms-conditions" target="_blank" data-i18n="link_terms">terms & conditions</a> <span
                                data-i18n="text_and">and</span> <a href="https://chalokvai.com/customer/terms/privacy-policy" target="_blank"
                                data-i18n="link_privacy">privacy policy</a><span
                                data-i18n="text_agree_suffix"></span></label>
                    </div>

                    <div id="termsError" class="error-text" style="display:none;"></div>

                    <div class="terms" style="margin-top:18px;">
                        <p class="footer-text" data-i18n="text_already_registered">Already registered? Use your preferred
                            sign-in method above.</p>
                    </div>

                </div>
            </div>

            <div class="auth-banner">
                <img src="{{ asset('assets/customer/auth/banner.png') }}" alt="banner" fetchpriority="high">
            </div>
            <script>
                const translations = {
                    en: {
                        login_welcome: "Welcome to Chalok Vai",
                        login_subtitle: "Sign in to continue your journey",
                        label_phone: "Mobile number",
                        placeholder_phone: "01XXXXXXXXX",
                        label_otp: "Enter OTP",
                        placeholder_otp: "6-digit code",
                        btn_signin: "Sign in",
                        btn_verify: "Verify OTP",
                        text_or: "Or",
                        btn_google_signin: "Sign in with Google",
                        text_agree: "I agree to the",
                        link_terms: "terms & conditions",
                        text_and: "and",
                        link_privacy: "privacy policy",
                        text_agree_suffix: "",
                        text_already_registered: "Already registered? Use your preferred sign-in method above."
                    },
                    bn: {
                        login_welcome: "Chalok Vai-এ স্বাগতম",
                        login_subtitle: "আপনার যাত্রা শুরু করতে সাইন ইন করুন",
                        label_phone: "মোবাইল নম্বর",
                        placeholder_phone: "০১XXXXXXXXX",
                        label_otp: "ওটিপি দিন",
                        placeholder_otp: "৬-সংখ্যার কোড",
                        btn_signin: "সাইন ইন",
                        btn_verify: "ওটিপি যাচাই করুন",
                        text_or: "অথবা",
                        btn_google_signin: "গুগল দিয়ে সাইন ইন করুন",
                        text_agree: "আমি",
                        link_terms: "শর্তাবলী",
                        text_and: "এবং",
                        link_privacy: "গোপনীয়তা নীতিতে",
                        text_agree_suffix: " সম্মত।",
                        text_already_registered: "ইতিমধ্যে নিবন্ধিত? উপরে আপনার পছন্দের সাইন-ইন পদ্ধতি ব্যবহার করুন।"
                    }
                };

                function translatePage(lang) {
                    document.querySelectorAll('[data-i18n]').forEach(el => {
                        const key = el.getAttribute('data-i18n');
                        if (translations[lang] && translations[lang][key]) {
                            if (el.tagName === 'INPUT' && el.getAttribute('placeholder')) {
                                el.placeholder = translations[lang][key];
                            } else {
                                el.textContent = translations[lang][key];
                            }
                        }
                    });
                    document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
                }

                const langOptions = document.querySelectorAll('.lang-option');

                // Language toggle functionality
                langOptions.forEach(option => {
                    option.addEventListener('click', () => {
                        langOptions.forEach(opt => opt.classList.remove('active'));
                        option.classList.add('active');

                        const lang = option.getAttribute('data-lang');
                        translatePage(lang);
                        localStorage.setItem('selectedLang', lang);
                    });
                });

                // Initialize language
                const savedLang = localStorage.getItem('selectedLang') || 'en';
                const activeOption = document.querySelector(`.lang-option[data-lang="${savedLang}"]`);
                if (activeOption) {
                    activeOption.click();
                } else {
                    translatePage('en');
                }
            </script>

@endsection