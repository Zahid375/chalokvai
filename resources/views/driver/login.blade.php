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

        .auth-step {
            display: none;
        }

        .auth-step.active {
            display: block;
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

        .btn-secondary {
            background: transparent;
            border: 2px solid #d9d9d9;
            color: #333;
            margin-top: 8px;
        }

        .btn-secondary:hover {
            border-color: #a3a3a3;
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

        .method-selection h3 {
            font-size: 18px;
            font-weight: 700;
            color: #111;
            margin-bottom: 8px;
        }

        .method-subtitle {
            color: #737373;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .method-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .method-option {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            border: 2px solid #d9d9d9;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .method-option:hover {
            border-color: #f97316;
            background: rgba(249, 115, 22, 0.05);
        }

        .method-icon {
            width: 48px;
            height: 48px;
            background: rgba(249, 115, 22, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f97316;
            font-size: 20px;
        }

        .method-content {
            flex: 1;
        }

        .method-content h4 {
            font-size: 16px;
            font-weight: 600;
            color: #111;
            margin-bottom: 4px;
        }

        .method-content p {
            font-size: 14px;
            color: #737373;
            margin: 0;
        }

        .method-arrow {
            color: #d9d9d9;
            font-size: 18px;
        }

        .sent-phone-text {
            color: #737373;
            font-size: 14px;
            margin-top: 8px;
        }

        .debug-otp {
            margin-top: 8px;
            font-size: 14px;
            color: #111827;
        }

        .otp-highlight {
            display: inline-block;
            background: linear-gradient(90deg, #fef3c7, #fde68a);
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 700;
            color: #b45309;
            margin-left: 6px;
        }

        .d-none {
            display: none !important;
        }

        .login-footer-text {
            text-align: center;
            margin-top: 16px;
            font-size: 14px;
            color: #737373;
        }

        .login-footer-text a {
            color: #f97316;
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer-text a:hover {
            text-decoration: underline;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #111;
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast.success {
            background: #10b981;
        }

        .toast.error {
            background: #ef4444;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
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
                        <h1 data-i18n="login_title">Chalok Vai - Driver Login</h1>
                        <p data-i18n="login_subtitle">Welcome to Chalok Vai. Sign in to access your account</p>
                    </div>

                    <!-- Phone Step -->
                    <div id="phoneStep" class="auth-step active">
                        <div class="form-group">
                            <label class="form-label" for="phoneInput" data-i18n="label_phone">Phone Number</label>
                            <input type="tel" id="phoneInput" class="input-text" placeholder="01XXXXXXXXX"
                                maxlength="15" inputmode="numeric" pattern="[0-9]*"
                                oninput="this.value=this.value.replace(/\D/g,'')" data-i18n="placeholder_phone">
                            <div class="error-text" id="phoneInputError"></div>
                        </div>
                        <button onclick="checkLoginMethods()" class="btn btn-primary"
                            data-i18n="btn_continue">Continue</button>
                    </div>

                    <!-- Method Selection Step -->
                    <div id="methodStep" class="auth-step">
                        <div class="method-selection">
                            <h3 data-i18n="title_choose_method">Choose Login Method</h3>
                            <p class="method-subtitle" data-i18n="subtitle_methods_enabled">Both login methods are
                                enabled for your account</p>

                            <div class="method-options">
                                <div class="method-option" id="otpMethodOption" onclick="selectLoginMethod('otp')">
                                    <div class="method-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="method-content">
                                        <h4 data-i18n="method_otp_title">OTP Verification</h4>
                                        <p data-i18n="method_otp_desc">Login with SMS verification code</p>
                                    </div>
                                    <div class="method-arrow">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </div>

                                <div class="method-option" id="passwordMethodOption"
                                    onclick="selectLoginMethod('password')">
                                    <div class="method-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <div class="method-content">
                                        <h4 data-i18n="method_password_title">Password Login</h4>
                                        <p data-i18n="method_password_desc">Login with your password</p>
                                    </div>
                                    <div class="method-arrow">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </div>
                            </div>

                            <button onclick="backToPhone()" class="btn btn-secondary" data-i18n="btn_back_phone">Back to
                                Phone</button>
                        </div>
                    </div>

                    <!-- OTP Step -->
                    <div id="otpStep" class="auth-step">
                        <div class="form-group">
                            <label class="form-label" for="otpInput" data-i18n="label_verification_code">Verification
                                Code</label>
                            <input type="text" id="otpInput" class="input-text" placeholder="Enter 6-digit OTP"
                                maxlength="6" data-i18n="placeholder_otp">
                            <p class="sent-phone-text"><span data-i18n="text_code_sent">Code sent to</span> <span
                                    id="sentPhone"></span></p>
                            <p id="debugOtpMessage" class="sent-phone-text debug-otp d-none" aria-hidden="true"></p>
                            <div class="error-text" id="otpInputError"></div>
                        </div>

                        <div class="button-group">
                            <button onclick="verifyOTP()" class="btn btn-primary" data-i18n="btn_verify_login">Verify &
                                Login</button>
                            <button onclick="backToMethods()" class="btn btn-secondary"
                                data-i18n="btn_back">Back</button>
                        </div>
                    </div>

                    <!-- Password Step (from method selection) -->
                    <div id="passwordStep" class="auth-step">
                        <div class="form-group">
                            <label class="form-label" for="loginInput" data-i18n="label_phone_email">Phone or
                                Email</label>
                            <input type="text" id="loginInput" class="input-text" placeholder="Phone number or email"
                                data-i18n="placeholder_phone_email">
                            <div class="error-text" id="loginInputError"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="passwordInput" data-i18n="label_password">Password</label>
                            <input type="password" id="passwordInput" class="input-text"
                                placeholder="Enter your password" data-i18n="placeholder_password">
                            <div class="error-text" id="passwordInputError"></div>
                        </div>

                        <div class="button-group">
                            <button onclick="loginWithPassword()" class="btn btn-primary"
                                data-i18n="btn_login">Login</button>
                            <button onclick="backToMethods()" class="btn btn-secondary"
                                data-i18n="btn_back">Back</button>
                        </div>
                    </div>

                    <!-- Direct Password Step (password-only login) -->
                    <div id="directPasswordStep" class="auth-step">
                        <div class="auth-header">
                            <h3 data-i18n="title_welcome_back">Welcome Back</h3>
                            <p id="directPasswordSubtitle" data-i18n="subtitle_signin">Sign in to your account</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="directLoginInput" data-i18n="label_phone_email">Phone or
                                Email</label>
                            <input type="text" id="directLoginInput" class="input-text"
                                placeholder="Enter phone number or email" data-i18n="placeholder_phone_email_enter">
                            <div class="error-text" id="directLoginInputError"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="directPasswordInput"
                                data-i18n="label_password">Password</label>
                            <input type="password" id="directPasswordInput" class="input-text"
                                placeholder="Enter your password" data-i18n="placeholder_password">
                            <div class="error-text" id="directPasswordInputError"></div>
                        </div>

                        <div class="button-group">
                            <button onclick="directPasswordLogin()" class="btn btn-primary"
                                data-i18n="btn_login">Login</button>
                        </div>

                        <div class="login-footer-text">
                            <p><span data-i18n="text_trouble">Having trouble?</span> <a href="#"
                                    onclick="showOtpFallback()" data-i18n="link_use_phone">Use phone verification
                                    instead</a></p>
                        </div>
                    </div>

                    <!-- Terms checkbox -->
                    <div class="agree-row">
                        <input type="checkbox" id="termsCheckbox" aria-describedby="termsError">
                        <label for="termsCheckbox">
                            <span data-i18n="text_agree">I agree to the </span>
                            <a href="{{ url('/driver/terms/terms-and-conditions') }}" target="_blank" rel="noopener"
                                data-i18n="link_terms_conditions">terms and conditions</a>
                            <span data-i18n="text_and"> and </span>
                            <a href="{{ url('/driver/terms/privacy-policy') }}" target="_blank" rel="noopener"
                                data-i18n="link_privacy_policy">privacy policy</a>
                        </label>
                    </div>
                    <div id="termsError" class="error-text"></div>
                </div>
            </div>

            <div class="auth-banner">
                <img src="{{ asset('assets/customer/auth/banner.png') }}" alt="Driver Login Banner">
            </div>
        </div>

        <!-- Toast -->
        <div id="toast" class="toast"></div>
    </div>

    <script>
        // Set up CSRF token for AJAX requests
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let currentPhone = '';
        let availableMethods = [];

        // Show any server-side warning passed via session
        @if (session('warning'))
            document.addEventListener('DOMContentLoaded', function () {
                showToast(@json(session('warning')), 'error');
            });
        @endif

            function showToast(message, type = 'info') {
                const toast = document.getElementById('toast');
                toast.textContent = message;
                toast.className = `toast show ${type}`;

                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }

        function clearErrors() {
            const ids = [
                'phoneInputError', 'otpInputError', 'loginInputError', 'passwordInputError', 'directLoginInputError',
                'directPasswordInputError', 'termsError'
            ];
            ids.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.textContent = '';
            });
        }

        // Ensure terms checkbox is accepted before proceeding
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

        // Check available login methods for phone number
        function checkLoginMethods() {
            const phoneInput = document.getElementById('phoneInput');
            const phone = phoneInput.value.trim();

            clearErrors();
            if (!ensureTermsAccepted()) return;
            if (!phone) {
                const err = document.getElementById('phoneInputError');
                if (err) err.textContent = 'Phone number is required';
                showToast('Please enter your phone number', 'error');
                phoneInput.focus();
                return;
            }

            // Phone validation
            const cleanPhone = phone.replace(/\D/g, '');
            if (cleanPhone.length < 10 || cleanPhone.length > 15) {
                const err = document.getElementById('phoneInputError');
                if (err) err.textContent = 'Enter a valid phone number (10-15 digits)';
                showToast('Please enter a valid phone number (10-15 digits)', 'error');
                phoneInput.focus();
                return;
            }

            currentPhone = phone;

            fetch('{{ route('driver.login-methods') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    phone: phone
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        availableMethods = data.methods;
                        console.log('Available methods:', data);

                        // If only one method available, go directly to that step
                        if (availableMethods.length === 1) {
                            const method = availableMethods[0];
                            console.log('Single method available:', method);

                            // Show appropriate form based on user preferences
                            if (method === 'password' && data.password_enabled && !data.otp_enabled) {
                                console.log('Redirecting to direct password login (password only enabled)');
                                showDirectPasswordStep(currentPhone);
                            } else if (method === 'otp' && data.otp_enabled && !data.password_enabled) {
                                console.log('Redirecting to OTP login (OTP only enabled)');
                                selectLoginMethod(method);
                            } else {
                                selectLoginMethod(method);
                            }
                        } else {
                            // Show method selection when both methods are available
                            console.log('Multiple methods available, showing selection');
                            showMethodSelection();
                        }
                    } else {
                        showToast(data.message || 'Failed to check login methods', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error checking login methods:', error);
                    showToast('Unable to check login methods. Please try again.', 'error');
                });
        }

        // Show method selection step
        function showMethodSelection() {
            // Hide/show method options based on available methods
            const otpOption = document.getElementById('otpMethodOption');
            const passwordOption = document.getElementById('passwordMethodOption');

            otpOption.style.display = availableMethods.includes('otp') ? 'flex' : 'none';
            passwordOption.style.display = availableMethods.includes('password') ? 'flex' : 'none';

            // Show method step
            document.getElementById('phoneStep').classList.remove('active');
            document.getElementById('methodStep').classList.add('active');
        }

        // Select login method
        function selectLoginMethod(method) {
            console.log('Selecting login method:', method);

            if (method === 'otp') {
                sendOTP();
            } else if (method === 'password') {
                showPasswordLogin();
            } else {
                console.error('Unknown login method:', method);
                showToast('Invalid login method selected', 'error');
            }
        }

        // Show password login form (from method selection)
        function showPasswordLogin() {
            document.getElementById('methodStep').classList.remove('active');
            document.getElementById('passwordStep').classList.add('active');

            // Pre-fill phone number
            document.getElementById('loginInput').value = currentPhone;
            document.getElementById('passwordInput').focus();
        }

        // Show direct password login form (password-only mode)
        function showDirectPasswordStep(phoneNumber = '') {
            document.getElementById('phoneStep').classList.remove('active');
            document.getElementById('methodStep').classList.remove('active');
            document.getElementById('passwordStep').classList.remove('active');
            document.getElementById('otpStep').classList.remove('active');
            document.getElementById('directPasswordStep').classList.add('active');

            // Pre-fill phone number if provided
            if (phoneNumber) {
                document.getElementById('directLoginInput').value = phoneNumber;
                document.getElementById('directPasswordSubtitle').textContent = `Continue with ${phoneNumber}`;
                document.getElementById('directPasswordInput').focus();
            } else {
                document.getElementById('directPasswordSubtitle').textContent = 'Sign in to your account';
                document.getElementById('directLoginInput').focus();
            }
        }

        // Login with password
        function loginWithPassword() {
            const loginInput = document.getElementById('loginInput').value.trim();
            const passwordInput = document.getElementById('passwordInput').value;

            clearErrors();
            if (!ensureTermsAccepted()) return;
            if (!loginInput) {
                const err = document.getElementById('loginInputError');
                if (err) err.textContent = 'Phone or email is required';
                showToast('Please enter your phone number or email', 'error');
                return;
            }

            if (!passwordInput) {
                const err = document.getElementById('passwordInputError');
                if (err) err.textContent = 'Password is required';
                showToast('Please enter your password', 'error');
                return;
            }

            fetch('{{ route('driver.login-password') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    login: loginInput,
                    password: passwordInput
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1000);
                    } else {
                        const perr = document.getElementById('passwordInputError');
                        if (perr) perr.textContent = data.message || 'Login failed';
                        showToast(data.message || 'Login failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong. Please try again.', 'error');
                });
        }

        // Direct password login (for password-only users)
        function directPasswordLogin() {
            const loginInput = document.getElementById('directLoginInput').value.trim();
            const passwordInput = document.getElementById('directPasswordInput').value;

            clearErrors();
            if (!ensureTermsAccepted()) return;
            if (!loginInput) {
                const err = document.getElementById('directLoginInputError');
                if (err) err.textContent = 'Phone or email is required';
                showToast('Please enter your phone number or email', 'error');
                document.getElementById('directLoginInput').focus();
                return;
            }

            if (!passwordInput) {
                const err = document.getElementById('directPasswordInputError');
                if (err) err.textContent = 'Password is required';
                showToast('Please enter your password', 'error');
                document.getElementById('directPasswordInput').focus();
                return;
            }

            const loginButton = document.querySelector('#directPasswordStep .btn-primary');
            loginButton.classList.add('loading');
            loginButton.disabled = true;

            fetch('{{ route('driver.login-password') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    login: loginInput,
                    password: passwordInput
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Login successful! Redirecting...', 'success');
                        window.location.href = data.redirect;
                    } else {
                        const perr = document.getElementById('directPasswordInputError');
                        if (perr) perr.textContent = data.message || 'Invalid credentials';
                        showToast(data.message || 'Invalid credentials', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Login failed. Please try again.', 'error');
                })
                .finally(() => {
                    loginButton.classList.remove('loading');
                    loginButton.disabled = false;
                });
        }

        // Show OTP fallback for direct password users
        function showOtpFallback() {
            document.getElementById('directPasswordStep').classList.remove('active');
            document.getElementById('phoneStep').classList.add('active');

            // Pre-fill phone number if we have it from direct login attempt
            const currentPhoneFromDirect = document.getElementById('directLoginInput').value.trim();
            if (currentPhoneFromDirect && currentPhoneFromDirect.match(/^\+?[\d\s\-\(\)]+$/)) {
                document.getElementById('phoneInput').value = currentPhoneFromDirect;
                currentPhone = currentPhoneFromDirect;
            }

            document.getElementById('phoneInput').focus();
        }

        // Navigation functions
        function backToPhone() {
            document.getElementById('methodStep').classList.remove('active');
            document.getElementById('otpStep').classList.remove('active');
            document.getElementById('passwordStep').classList.remove('active');
            document.getElementById('directPasswordStep').classList.remove('active');
            document.getElementById('phoneStep').classList.add('active');
            const debugMsg = document.getElementById('debugOtpMessage');
            if (debugMsg) debugMsg.classList.add('d-none');
        }

        function backToMethods() {
            document.getElementById('otpStep').classList.remove('active');
            document.getElementById('passwordStep').classList.remove('active');
            document.getElementById('directPasswordStep').classList.remove('active');

            const debugMsg = document.getElementById('debugOtpMessage');
            if (debugMsg) debugMsg.classList.add('d-none');

            if (availableMethods.length > 1) {
                document.getElementById('methodStep').classList.add('active');
            } else {
                document.getElementById('phoneStep').classList.add('active');
            }
        }

        function sendOTP() {
            const phoneInput = document.getElementById('phoneInput');
            const phone = phoneInput.value.trim();

            clearErrors();
            if (!ensureTermsAccepted()) return;
            if (!phone) {
                const err = document.getElementById('phoneInputError');
                if (err) err.textContent = 'Phone number is required';
                showToast('Please enter your phone number', 'error');
                phoneInput.focus();
                return;
            }

            const cleanPhone = phone.replace(/\D/g, '');
            if (cleanPhone.length < 10 || cleanPhone.length > 15) {
                const err = document.getElementById('phoneInputError');
                if (err) err.textContent = 'Enter a valid phone number (10-15 digits)';
                showToast('Please enter a valid phone number (10-15 digits)', 'error');
                phoneInput.focus();
                return;
            }

            currentPhone = phone;

            fetch('{{ route('driver.send-otp') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    phone: phone
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        document.getElementById('phoneStep').classList.remove('active');
                        document.getElementById('methodStep').classList.remove('active');
                        document.getElementById('otpStep').classList.add('active');
                        document.getElementById('sentPhone').textContent = phone;
                        const debugEl = document.getElementById('debugOtpMessage');
                        if (debugEl) {
                            if (data.otp) {
                                debugEl.innerHTML = `Your OTP is <span class="otp-highlight">${data.otp}</span>`;
                                debugEl.classList.remove('d-none');
                            } else {
                                debugEl.classList.add('d-none');
                            }
                        }
                        document.getElementById('otpInput').focus();
                    } else {
                        showToast(data.message || 'Failed to send OTP', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong. Please try again.', 'error');
                });
        }

        function verifyOTP() {
            const otpInput = document.getElementById('otpInput');
            const otp = otpInput.value.trim();

            clearErrors();
            if (!otp || otp.length !== 6) {
                const err = document.getElementById('otpInputError');
                if (err) err.textContent = 'Enter the 6-digit OTP';
                showToast('Please enter the 6-digit OTP', 'error');
                return;
            }

            fetch('{{ route('driver.verify-otp') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    phone: currentPhone,
                    otp: otp
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            window.location.href = data.redirect_url || '{{ route('driver.dashboard') }}';
                        }, 1000);
                    } else {
                        showToast(data.message || 'Invalid OTP', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Verification failed. Please try again.', 'error');
                });
        }

        // Auto-focus on phone input when page loads and wire checkbox listener
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('phoneInput').focus();
            const cb = document.getElementById('termsCheckbox');
            if (cb) {
                cb.addEventListener('change', function () {
                    const err = document.getElementById('termsError');
                    if (err && cb.checked) err.textContent = '';
                });
            }
        });

        // Enter key handlers
        document.getElementById('phoneInput').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                checkLoginMethods();
            }
        });

        document.getElementById('otpInput').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                verifyOTP();
            }
        });

        // Language translations
        const translations = {
            en: {
                login_title: "Chalok Vai - Driver Login",
                login_subtitle: "Welcome to Chalok Vai. Sign in to access your account",
                label_phone: "Phone Number",
                placeholder_phone: "01XXXXXXXXX",
                btn_continue: "Continue",
                label_verification_code: "Verification Code",
                placeholder_otp: "Enter 6-digit OTP",
                text_code_sent: "Code sent to",
                btn_verify_login: "Verify & Login",
                btn_back: "Back",
                title_choose_method: "Choose Login Method",
                subtitle_methods_enabled: "Both login methods are enabled for your account",
                method_otp_title: "OTP Verification",
                method_otp_desc: "Login with SMS verification code",
                method_password_title: "Password Login",
                method_password_desc: "Login with your password",
                btn_back_phone: "Back to Phone",
                label_phone_email: "Phone or Email",
                placeholder_phone_email: "Phone number or email",
                label_password: "Password",
                placeholder_password: "Enter your password",
                btn_login: "Login",
                title_welcome_back: "Welcome Back",
                subtitle_signin: "Sign in to your account",
                placeholder_phone_email_enter: "Enter phone number or email",
                text_trouble: "Having trouble?",
                link_use_phone: "Use phone verification instead",
                text_agree: "I agree to the",
                link_terms_conditions: "terms and conditions",
                text_and: "and",
                link_privacy_policy: "privacy policy"
            },
            bn: {
                login_title: "Chalok Vai - ড্রাইভার লগইন",
                login_subtitle: "Chalok Vai-এ স্বাগতম। আপনার অ্যাকাউন্ট অ্যাক্সেস করতে সাইন ইন করুন",
                label_phone: "ফোন নম্বর",
                placeholder_phone: "০১XXXXXXXXX",
                btn_continue: "চালিয়ে যান",
                label_verification_code: "যাচাইকরণ কোড",
                placeholder_otp: "৬-সংখ্যার ওটিপি দিন",
                text_code_sent: "কোড পাঠানো হয়েছে",
                btn_verify_login: "যাচাই করুন এবং লগইন করুন",
                btn_back: "ফিরে যান",
                title_choose_method: "লগইন পদ্ধতি বেছে নিন",
                subtitle_methods_enabled: "আপনার অ্যাকাউন্টের জন্য উভয় লগইন পদ্ধতি চালু আছে",
                method_otp_title: "ওটিপি যাচাইকরণ",
                method_otp_desc: "এসএমএস যাচাইকরণ কোড দিয়ে লগইন করুন",
                method_password_title: "পাসওয়ার্ড লগইন",
                method_password_desc: "আপনার পাসওয়ার্ড দিয়ে লগইন করুন",
                btn_back_phone: "ফোনে ফিরে যান",
                label_phone_email: "ফোন বা ইমেল",
                placeholder_phone_email: "ফোন নম্বর বা ইমেল",
                label_password: "পাসওয়ার্ড",
                placeholder_password: "আপনার পাসওয়ার্ড দিন",
                btn_login: "লগইন",
                title_welcome_back: "স্বাগতম",
                subtitle_signin: "আপনার অ্যাকাউন্টে সাইন ইন করুন",
                placeholder_phone_email_enter: "ফোন নম্বর বা ইমেল দিন",
                text_trouble: "সমস্যা হচ্ছে?",
                link_use_phone: "পরিবর্তে ফোন যাচাইকরণ ব্যবহার করুন",
                text_agree: "আমি",
                link_terms_conditions: "শর্তাবলী",
                text_and: "এবং",
                link_privacy_policy: "গোপনীয়তা নীতিতে"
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
</body>

</html>