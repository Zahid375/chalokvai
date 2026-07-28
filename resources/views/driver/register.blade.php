<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Driver - Register</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @include('partials.pwa_tags')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            margin: 0;
            padding: 75px 0 0 0;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 16px;
            min-height: calc(100vh - 75px);
        }

        /* Language Dropdown */
        .language-dropdown {
            position: absolute;
            right: 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .language-dropdown .globe-icon {
            color: #ffffff;
            font-size: 24px;
            transition: color 0.3s;
        }

        .language-dropdown:hover .globe-icon {
            color: #cccccc;
        }

        .language-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 10px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .language-menu.show {
            display: block;
        }

        .language-menu-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            color: #333;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .language-menu-item:last-child {
            border-bottom: none;
        }

        .language-menu-item:hover {
            background: #f5f5f5;
        }

        .language-menu-item.active {
            background: #f0f0f0;
            font-weight: 600;
            color: #000;
        }

        .login-card {
            background: transparent;
            border-radius: 12px;
            box-shadow: none;
            width: 400px;
            padding: 30px;
            position: relative;
        }

        .login-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .login-header .logo {
            font-size: 36px;
            color: #000000;
            margin-right: 15px;
        }

        .login-title {
            margin: 0;
            font-size: 24px;
        }

        .login-subtitle {
            margin: 2px 0 0 0;
            font-size: 14px;
            color: #666;
        }

        /* Input fields */
        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #333;
        }

        .phone-input-wrapper {
            display: flex;
            align-items: center;
            background-color: #ffffff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 0 12px;
            height: 44px;
            cursor: text;
        }

        .phone-input-wrapper i {
            margin-right: 10px;
            color: #555;
            min-width: 20px;
            text-align: center;
        }

        .phone-input-wrapper input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 14px;
            background-color: transparent !important;
            width: 100%;
            height: 100%;
            padding: 0 8px;
            box-sizing: border-box;
            border-radius: 0;
        }

        .phone-input-wrapper input:focus {
            outline: none;
            box-shadow: none;
            background-color: transparent !important;
        }

        .phone-input-wrapper.textarea-wrapper {
            align-items: flex-start;
            padding: 8px 12px;
            min-height: 84px;
        }

        .phone-input-wrapper.textarea-wrapper i {
            margin-top: 8px;
        }

        .phone-input-wrapper textarea {
            border: none;
            outline: none;
            background-color: transparent !important;
            width: 100%;
            height: 100%;
            padding: 6px 8px;
            box-sizing: border-box;
            resize: vertical;
            font-size: 14px;
            border-radius: 0;
        }

        .phone-input-wrapper textarea:focus {
            outline: none;
            box-shadow: none;
            background-color: transparent !important;
        }

        /* DOB small selects */
        .dob-row {
            display: flex;
            gap: 8px;
        }

        .dob-row select {
            flex: 1;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #e6e9ef;
            font-size: 14px;
            background-color: #ffffff !important;
            color: #0f172a !important;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .dob-row select:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.08);
            outline: none;
        }

        .dob-row .dob-year {
            flex: 1.4;
        }

        ::placeholder {
            color: #888;
            opacity: 1;
            background-color: transparent;
        }

        /* Button */
        .btn-primary {
            width: 100%;
            padding: 12px;
            background: #1a73e8;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: #1669c1;
        }

        /* Toast placeholder */
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .toast.show {
            opacity: 1;
        }

        /* Language Switcher */
        .language-switch {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
            padding: 12px 20px;
            background: transparent;
            border-bottom: none;
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 500;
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

        @media (max-width: 768px) {
            .header-title {
                display: none !important;
            }
        }
    </style>
</head>


<body>
    <div class="app">
        <!-- Header -->
        <div class="header"
            style="background: #000000; color:#fff; padding:0 20px; display:flex; align-items:center; justify-content:center; position:fixed; top:0; left:0; width:100%; z-index:1000; min-height:75px;">
            <img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                style="height:50px; width:auto; position:absolute; left:20px;">
            <h1 class="header-title" style="margin:0; font-size:20px; font-weight:700; color:#fff;">
                <span data-i18n="header_title">Registration</span>
            </h1>

            <!-- Language Dropdown -->
            <div class="language-dropdown" id="languageDropdown">
                <i class="fas fa-globe globe-icon"></i>
                <div class="language-menu" id="languageMenu">
                    <div class="language-menu-item active" data-lang="en">English</div>
                    <div class="language-menu-item" data-lang="bn">বাংলা</div>
                </div>
            </div>
        </div>

        <div class="login-container">
            <div class="login-card">
                <div class="page-indicator"
                    style="position:absolute;top:12px;right:14px;font-size:13px;color:#6b7280;font-weight:600"
                    data-i18n="text_page_indicator">
                    Page 1 of 3</div>
                <!-- Logo & Header -->
                <div class="login-header">
                    <div class="logo">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h1 class="login-title" data-i18n="title_register">Profile Information</h1>
                    </div>
                </div>

                <!-- Registration Form -->
                <div class="login-content">
                    <form method="POST" action="{{ route('driver.register.post') }}" autocomplete="off">
                        @csrf

                        <!-- Hidden dummy fields to discourage browser autofill/password managers -->
                        <input type="text" name="fake_username" id="fake_username" style="display:none"
                            autocomplete="off" />
                        <input type="password" name="fake_password" id="fake_password" style="display:none"
                            autocomplete="new-password" />

                        <div class="input-group">
                            <label for="name"><span data-i18n="label_fullname">Full Name</span> <span
                                    style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" placeholder="Your full name" autocomplete="off"
                                    value="{{ old('name', session('onboard_prefill.name')) }}"
                                    data-i18n="placeholder_fullname">
                            </div>
                            @error('name')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="dob"><span data-i18n="label_dob">Date of birth</span> <span
                                    style="color:#000">*</span></label>
                            <div class="dob-row">
                                <select id="dob_month" name="dob_month" aria-label="Month">
                                    <option value="" data-i18n="option_month">Month</option>
                                </select>
                                <select id="dob_day" name="dob_day" aria-label="Day">
                                    <option value="" data-i18n="option_day">Day</option>
                                </select>
                                <select id="dob_year" name="dob_year" class="dob-year" aria-label="Year">
                                    <option value="" data-i18n="option_year">Year</option>
                                </select>
                            </div>
                            @if ($errors->has('dob_day') || $errors->has('dob_month') || $errors->has('dob_year'))
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">
                                    {{ $errors->first('dob_day') ?? $errors->first('dob_month') ?? $errors->first('dob_year') }}
                                </div>
                            @endif
                        </div>

                        <div class="input-group">
                            <label for="phone"><span data-i18n="label_phone">Phone number</span> <span
                                    style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" autocomplete="off"
                                    inputmode="numeric" pattern="[0-9]*" maxlength="15"
                                    value="{{ old('phone', session('onboard_prefill.phone')) }}"
                                    oninput="this.value=this.value.replace(/\D/g,'')"
                                    @if(session('onboard_prefill.phone')) readonly @endif data-i18n="placeholder_phone">
                            </div>
                            @if(session('onboard_prefill.phone'))
                                <div style="color:#10b981; font-size:13px; margin-top:6px;" data-i18n="text_verified_phone">
                                    Verified phone — number
                                    cannot be changed here.</div>
                            @endif
                            @error('phone')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="input-group">
                            <label for="email"><span data-i18n="label_email">Email</span> <span style="color:#6b7280"
                                    data-i18n="text_optional">(Optional)</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="Your email address"
                                    autocomplete="off" value="{{ old('email', session('onboard_prefill.email')) }}"
                                    data-i18n="placeholder_email">
                            </div>
                            @error('email')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="nid_number"><span data-i18n="label_nid">NID number</span> <span
                                    style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-id-card"></i>
                                <input type="tel" id="nid_number" name="nid_number"
                                    placeholder="Enter your 10 or 17 digit NID number" autocomplete="off"
                                    inputmode="numeric" pattern="^(?:\d{10}|\d{17})$" maxlength="17"
                                    value="{{ old('nid_number', session('onboard_prefill.nid_number')) }}"
                                    oninput="this.value=this.value.replace(/\D/g,''); if (this.value.length>17) this.value=this.value.slice(0,17);"
                                    data-i18n="placeholder_nid">
                            </div>
                            @error('nid_number')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                            <div id="nidClientError"
                                style="color:#dc2626; font-size: 13px; margin-top:6px; display:none;"></div>
                        </div>

                        <div class="input-group">
                            <label for="present_address"><span data-i18n="label_present_address">Present address</span>
                                <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper textarea-wrapper">
                                <i class="fas fa-map-marker-alt"></i>
                                <textarea id="present_address" name="present_address" rows="3"
                                    placeholder="Enter your present address"
                                    data-i18n="placeholder_present_address">{{ old('present_address', session('onboard_prefill.present_address')) }}</textarea>
                            </div>
                            @error('present_address')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="permanent_address"><span data-i18n="label_permanent_address">Permanent
                                    address</span> <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper textarea-wrapper">
                                <i class="fas fa-home"></i>
                                <textarea id="permanent_address" name="permanent_address" rows="3"
                                    placeholder="Enter your permanent address"
                                    data-i18n="placeholder_permanent_address">{{ old('permanent_address', session('onboard_prefill.permanent_address')) }}</textarea>
                            </div>
                            @error('permanent_address')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="emergency_contact"><span data-i18n="label_emergency_contact">Emergency contact
                                    number</span> <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="emergency_contact" name="emergency_contact"
                                    placeholder="Emergency contact number" autocomplete="off" inputmode="numeric"
                                    pattern="[0-9]*" maxlength="15"
                                    value="{{ old('emergency_contact', session('onboard_prefill.emergency_contact')) }}"
                                    oninput="this.value=this.value.replace(/\D/g,'')"
                                    data-i18n="placeholder_emergency_contact">
                            </div>
                            @error('emergency_contact')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Passwords are hidden and set from the controller ($defaultPassword) -->
                        <input type="hidden" id="password" name="password" value="{{ $defaultPassword ?? '12345678' }}">
                        <input type="hidden" id="password_confirmation" name="password_confirmation"
                            value="{{ $defaultPassword ?? '12345678' }}">

                        <div class="button-group">
                            <button type="submit" class="btn-primary" data-i18n="btn_save_continue">Save and
                                continue</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Toast -->
        <div id="toast" class="toast"></div>
    </div>
    <script>
        // Populate month/day/year selects and update days when month/year change
        (function () {
            const monthEl = document.getElementById('dob_month');
            const dayEl = document.getElementById('dob_day');
            const yearEl = document.getElementById('dob_year');

            const oldMonth = '{{ old('dob_month', session('onboard_prefill.dob_month')) }}';
            const oldDay = '{{ old('dob_day', session('onboard_prefill.dob_day')) }}';
            const oldYear = '{{ old('dob_year', session('onboard_prefill.dob_year')) }}';

            function pad(n) { return n < 10 ? '0' + n : '' + n }

            // Populate months with names (January - December)
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            for (let i = 0; i < 12; i++) {
                const m = i + 1;
                const opt = document.createElement('option'); opt.value = m; opt.text = monthNames[i];
                if (oldMonth == m || oldMonth == pad(m)) opt.selected = true;
                monthEl.appendChild(opt);
            }

            // Populate years from current down to 1860
            const currentYear = new Date().getFullYear();
            for (let y = currentYear; y >= 1860; y--) {
                const opt = document.createElement('option'); opt.value = y; opt.text = y;
                if (oldYear == y) opt.selected = true;
                yearEl.appendChild(opt);
            }

            function daysInMonth(year, month) {
                if (!year) year = new Date().getFullYear();
                return new Date(year, month, 0).getDate();
            }

            function populateDays() {
                const m = parseInt(monthEl.value, 10);
                const y = parseInt(yearEl.value, 10) || new Date().getFullYear();
                const days = (m && y) ? daysInMonth(y, m) : 31;
                // remember selected
                const selected = dayEl.value;
                dayEl.innerHTML = '<option value="">Day</option>';
                for (let d = 1; d <= days; d++) {
                    const opt = document.createElement('option'); opt.value = d; opt.text = d;
                    if (oldDay == d || (selected == d)) opt.selected = true;
                    dayEl.appendChild(opt);
                }
            }

            monthEl.addEventListener('change', populateDays);
            yearEl.addEventListener('change', populateDays);

            // initial populate
            populateDays();
        })();
    </script>
    <script>
        // Client-side validation: ensure NID (if provided) is either 10 or 17 digits
        (function () {
            const form = document.querySelector('form');
            if (!form) return;
            const nidEl = document.getElementById('nid_number');
            const nidErrEl = document.getElementById('nidClientError');

            function clearError() { nidErrEl.style.display = 'none'; nidErrEl.textContent = ''; }

            form.addEventListener('submit', function (e) {
                if (!nidEl) return; // no nid field
                clearError();
                const v = (nidEl.value || '').trim();
                if (v.length === 0) return; // optional
                if (!(v.length === 10 || v.length === 17)) {
                    e.preventDefault();
                    nidErrEl.textContent = 'Please enter your 10 or 17 digit NID number';
                    nidErrEl.style.display = 'block';
                    nidEl.focus();
                    window.scrollTo({ top: nidEl.getBoundingClientRect().top + window.scrollY - 100, behavior: 'smooth' });
                    return false;
                }
                return true;
            });
        })();
    </script>

    <script>
        const translations = {
            en: {
                header_title: "Registration",
                text_page_indicator: "Page 1 of 3",
                title_register: "Profile Information",
                subtitle_profile_info: "Profile Information",
                label_fullname: "Full Name",
                placeholder_fullname: "Your full name",
                label_dob: "Date of birth",
                option_month: "Month",
                option_day: "Day",
                option_year: "Year",
                label_phone: "Phone number",
                placeholder_phone: "01XXXXXXXXX",
                text_verified_phone: "Verified phone — number cannot be changed here.",
                label_email: "Email",
                text_optional: "(Optional)",
                placeholder_email: "Your email address",
                label_nid: "NID number",
                placeholder_nid: "Enter your 10 or 17 digit NID number",
                label_present_address: "Present address",
                placeholder_present_address: "Enter your present address",
                label_permanent_address: "Permanent address",
                placeholder_permanent_address: "Enter your permanent address",
                label_emergency_contact: "Emergency contact number",
                placeholder_emergency_contact: "Emergency contact number",
                btn_save_continue: "Save and continue"
            },
            bn: {
                header_title: "নিবন্ধন",
                text_page_indicator: "পৃষ্ঠা ১ এর ৩",
                title_register: "প্রোফাইল তথ্য",
                subtitle_profile_info: "প্রোফাইল তথ্য",
                label_fullname: "পুরো নাম",
                placeholder_fullname: "আপনার পুরো নাম",
                label_dob: "জন্ম তারিখ",
                option_month: "মাস",
                option_day: "দিন",
                option_year: "বছর",
                label_phone: "মোবাইল নম্বর",
                placeholder_phone: "০১XXXXXXXXX",
                text_verified_phone: "যাচাইকৃত ফোন — নম্বর এখানে পরিবর্তন করা যাবে না।",
                label_email: "ইমেল",
                text_optional: "(ঐচ্ছিক)",
                placeholder_email: "আপনার ইমেল ঠিকানা",
                label_nid: "এনআইডি নম্বর",
                placeholder_nid: "আপনার ১০ বা ১৭ সংখ্যার এনআইডি নম্বর লিখুন",
                label_present_address: "বর্তমান ঠিকানা",
                placeholder_present_address: "আপনার বর্তমান ঠিকানা লিখুন",
                label_permanent_address: "স্থায়ী ঠিকানা",
                placeholder_permanent_address: "আপনার স্থায়ী ঠিকানা লিখুন",
                label_emergency_contact: "জরুরী যোগাযোগের নম্বর",
                placeholder_emergency_contact: "জরুরী যোগাযোগের নম্বর",
                btn_save_continue: "সংরক্ষণ করুন এবং চালিয়ে যান"
            }
        };

        function toBanglaDigits(str) {
            return str.toString().replace(/\d/g, d => "০১২৩৪৫৬৭৮৯"[d]);
        }

        function translatePage(lang) {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    if ((el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') && el.getAttribute('placeholder')) {
                        el.placeholder = translations[lang][key];
                    } else if (el.tagName === 'OPTION') {
                        el.text = translations[lang][key];
                    } else {
                        el.textContent = translations[lang][key];
                    }
                }
            });

            // Convert numbers in inputs if needed (optional, typically users type in English digits for systems but display can be Bangla)
            // For now, we mainly handle static text. 
            // If the user wants specific inputs to show Bangla digits, we can add that logic, 
            // but for form inputs meant for database (phone, NID), keeping English digits is usually safer unless backend handles conversion.

            document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
        }


        // Language dropdown toggle
        const languageDropdown = document.getElementById('languageDropdown');
        const languageMenu = document.getElementById('languageMenu');

        if (languageDropdown) {
            languageDropdown.addEventListener('click', function (e) {
                e.stopPropagation();
                languageMenu.classList.toggle('show');
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function () {
            if (languageMenu) {
                languageMenu.classList.remove('show');
            }
        });

        // Language menu items
        const menuItems = document.querySelectorAll('.language-menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                menuItems.forEach(mi => mi.classList.remove('active'));
                this.classList.add('active');

                const lang = this.getAttribute('data-lang');
                translatePage(lang);
                localStorage.setItem('selectedLang', lang);
                languageMenu.classList.remove('show');
            });
        });

        // Initialize language
        const savedLang = localStorage.getItem('selectedLang') || 'en';
        const activeMenuItem = document.querySelector(`.language-menu-item[data-lang="${savedLang}"]`);
        if (activeMenuItem) {
            menuItems.forEach(mi => mi.classList.remove('active'));
            activeMenuItem.classList.add('active');
            translatePage(savedLang);
        } else {
            translatePage('en');
        }
        <script>
        // Make the entire input wrapper clickable
            document.addEventListener('DOMContentLoaded', function() {
            const wrappers = document.querySelectorAll('.phone-input-wrapper');
            wrappers.forEach(function(wrapper) {
                wrapper.addEventListener('click', function (e) {
                    // prevent infinite recursion if the click was on the input itself
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

                    const input = wrapper.querySelector('input, textarea');
                    if (input) {
                        input.focus();
                    }
                });
            });
        });
    </script>
    @include('partials.pwa_scripts')
</body>

</html>