<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Driver Login - Chalok Vai</title>
    <link rel="preload" as="image" href="{{ asset('assets/customer/auth/banner.png') }}" type="image/png" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @include('partials.pwa_tags')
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

        .input-text {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d9d9d9;
            border-radius: 12px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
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
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-google:hover {
            border-color: #a3a3a3;
            background: rgba(0, 0, 0, 0.02);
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

        .language-switch .divider::before,
        .language-switch .divider::after {
            content: none;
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

        .agree-row a:hover {
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            color: #737373;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="language-switch">
                <span class="lang-option active" data-lang="en">EN</span>
                <span class="divider"></span>
                <span class="lang-option" data-lang="bn">BN</span>
            </div>

            <div class="auth-mobile-banner">
                <img src="{{ asset('assets/customer/auth/banner.png') }}" alt="Driver Login Banner">
            </div>

            <div class="auth-login">
                <div class="auth-content">
                    <div class="auth-header">
                        <h1 data-i18n="login_title">Welcome to Chalok Vai</h1>
                        <p data-i18n="login_subtitle">Sign in to manage rides, earnings and availability</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phoneInputInline" data-i18n="label_phone">Phone Number</label>
                        <input id="phoneInputInline" name="phone" type="tel" class="input-text"
                            placeholder="01XXXXXXXXX" data-i18n="placeholder_phone">
                        <div id="phoneError" class="error-text" style="display:none;"></div>
                    </div>

                    <button id="inlineSignInBtn" class="btn btn-primary" data-i18n="btn_signin">Sign in</button>

                    <div class="divider"><span data-i18n="text_or">Or</span></div>

                    <a id="googleSignInBtn" href="{{ route('driver.login.google') }}" class="btn-google">
                        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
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
                    </a>

                    <div class="agree-row">
                        <input type="checkbox" id="termsCheckbox" aria-describedby="termsError">
                        <label for="termsCheckbox">
                            <span data-i18n="text_agree">I agree to the </span>
                            <a href="{{ url('/driver/terms/terms-and-conditions') }}" target="_blank" rel="noopener"
                                data-i18n="link_terms_conditions">terms & conditions</a>
                            <span data-i18n="text_and"> and </span>
                            <a href="{{ url('/driver/terms/privacy-policy') }}" target="_blank" rel="noopener"
                                data-i18n="link_privacy_policy">privacy policy</a>
                        </label>
                    </div>
                    <div id="termsError" class="error-text"></div>

                    <p class="footer-text" data-i18n="text_already_registered">Already registered? Use your preferred
                        sign-in method above.</p>
                </div>
            </div>

            <div class="auth-banner">
                <img src="{{ asset('assets/customer/auth/banner.png') }}" alt="Driver Login Banner">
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

        const translations = {
            en: {
                login_title: "Welcome to Chalok Vai",
                login_subtitle: "Sign in to manage rides, earnings and availability",
                label_phone: "Phone Number",
                placeholder_phone: "01XXXXXXXXX",
                btn_signin: "Sign in",
                text_or: "Or",
                btn_google_signin: "Sign in with Google",
                text_agree: "I agree to the",
                link_terms_conditions: "terms & conditions",
                text_and: "and",
                link_privacy_policy: "privacy policy",
                text_already_registered: "Already registered? Use your preferred sign-in method above."
            },
            bn: {
                login_title: "Chalok Vai-এ স্বাগতম",
                login_subtitle: "রাইড, আয় এবং প্রাপ্যতা পরিচালনা করতে সাইন ইন করুন",
                label_phone: "মোবাইল নম্বর",
                placeholder_phone: "০১XXXXXXXXX",
                btn_signin: "সাইন ইন",
                text_or: "অথবা",
                btn_google_signin: "গুগল দিয়ে সাইন ইন করুন",
                text_agree: "আমি",
                link_terms_conditions: "শর্তাবলী",
                text_and: "এবং",
                link_privacy_policy: "গোপনীয়তা নীতিতে",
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

        // Ensure terms checkbox is accepted before inline sign-in
        function ensureTermsAccepted() {
            const cb = document.getElementById('termsCheckbox');
            const err = document.getElementById('termsError');
            if (!cb) return true;
            if (!cb.checked) {
                if (err) err.textContent = 'You must read and accept the Privacy Policy to proceed';
                try {
                    cb.focus();
                } catch (e) { }
                return false;
            }
            if (err) err.textContent = '';
            return true;
        }

        // Clear error when checkbox changes
        document.addEventListener('DOMContentLoaded', function () {
            const cb = document.getElementById('termsCheckbox');
            if (cb) cb.addEventListener('change', function () {
                const err = document.getElementById('termsError');
                if (err && cb.checked) err.textContent = '';
            });
        });

        // Inline phone sign-in: POST to send-otp endpoint and redirect to verify on success
        document.getElementById('inlineSignInBtn').addEventListener('click', function () {
            // Require terms acceptance
            if (!ensureTermsAccepted()) return;
            const phone = document.getElementById('phoneInputInline').value.trim();
            const phoneError = document.getElementById('phoneError');

            if (!phone) {
                if (phoneError) {
                    phoneError.textContent = 'Please enter your phone number';
                    phoneError.style.display = 'block';
                }
                return;
            }

            if (phoneError) phoneError.style.display = 'none';

            this.disabled = true; this.innerText = 'Sending...';

            fetch('{{ route('driver.send-otp') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    phone: phone
                })
            }).then(r => r.json()).then(data => {
                if (data.ok) {
                    showToast('success', data.message || 'OTP sent successfully');
                    // Redirect to verify page which reads phone from session
                    setTimeout(() => {
                        window.location.href = '{{ route('driver.login.verify') }}';
                    }, 1000);
                } else {
                    const errorMsg = data.message || 'Failed to send OTP.';
                    showToast('error', errorMsg);
                    if (phoneError) {
                        phoneError.textContent = errorMsg;
                        phoneError.style.display = 'block';
                    }
                }
            }).catch(err => {
                console.error(err);
                const errorMsg = 'Unable to send OTP.';
                showToast('error', errorMsg);
                if (phoneError) {
                    phoneError.textContent = errorMsg;
                    phoneError.style.display = 'block';
                }
            }).finally(() => {
                this.disabled = false; this.innerText = 'Sign in';
            });
        });

        // Require terms acceptance before following the Google sign-in link
        const googleBtn = document.getElementById('googleSignInBtn');
        if (googleBtn) {
            googleBtn.addEventListener('click', function (e) {
                if (!ensureTermsAccepted()) {
                    e.preventDefault();
                    return;
                }
                // allow default navigation to OAuth route
            });
        }
    </script>
</body>

</html>