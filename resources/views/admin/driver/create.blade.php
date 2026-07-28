@extends('admin.layouts.main')

@section('title', 'Add Driver')

@section('content')
    <div class="container-fluid">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-link text-gray-800 p-0 mr-3"
                title="Back to Drivers">
                <i class="fas fa-chevron-left fa-lg"></i>
            </a>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Add New Driver</h1>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('admin.drivers.store') }}" method="POST" enctype="multipart/form-data"
                    id="adminDriverCreateForm">
                    @csrf
                    <input type="hidden" name="step" id="step" value="personal">
                    <h5>Step 1 — Personal information</h5>
                    <div class="row gx-2">
                        <div class="col-12 col-md-6 mb-2">
                            <label for="name" class="form-label small">Name <span style="color:#dc2626">*</span></label>
                            <input id="name" type="text" name="name"
                                class="form-control form-control-sm @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="date_of_birth" class="form-label small">Date of birth <span
                                    style="color:#dc2626">*</span></label>
                            <input id="date_of_birth" type="date" name="date_of_birth"
                                class="form-control form-control-sm @error('date_of_birth') is-invalid @enderror"
                                value="{{ old('date_of_birth') }}">
                            @error('date_of_birth') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="phone" class="form-label small">Phone <span style="color:#dc2626">*</span></label>
                            <input id="phone" type="text" name="phone"
                                class="form-control form-control-sm @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}">
                            @error('phone') <small class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="email" class="form-label small">Email</label>
                            <input id="email" type="email" name="email"
                                class="form-control form-control-sm @error('email') is-invalid @enderror"
                                value="{{ old('email') }}">
                            @error('email') <small class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="nid_number" class="form-label small">NID number <span
                                    style="color:#dc2626">*</span></label>
                            <input id="nid_number" type="text" name="nid_number"
                                class="form-control form-control-sm @error('nid_number') is-invalid @enderror"
                                value="{{ old('nid_number') }}">
                            @error('nid_number') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="emergency_contact" class="form-label small">Emergency contact <span
                                    style="color:#dc2626">*</span></label>
                            <input id="emergency_contact" type="text" name="emergency_contact"
                                class="form-control form-control-sm @error('emergency_contact') is-invalid @enderror"
                                value="{{ old('emergency_contact') }}">
                            @error('emergency_contact') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="present_address" class="form-label small">Present address <span
                                    style="color:#dc2626">*</span></label>
                            <textarea id="present_address" name="present_address"
                                class="form-control form-control-sm @error('present_address') is-invalid @enderror"
                                rows="2">{{ old('present_address') }}</textarea>
                            @error('present_address') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label for="permanent_address" class="form-label small">Permanent address <span
                                    style="color:#dc2626">*</span></label>
                            <textarea id="permanent_address" name="permanent_address"
                                class="form-control form-control-sm @error('permanent_address') is-invalid @enderror"
                                rows="2">{{ old('permanent_address') }}</textarea>
                            @error('permanent_address') <div class="field-error"
                            style="color:#dc2626; font-size: 12px; margin-top:4px;">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-between gap-2 mt-2">
                        <a href="{{ route('admin.drivers.index') }}" class="btn btn-sm btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary">Save & Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const to2 = document.getElementById('to-step-2');
            const to3 = document.getElementById('to-step-3');
            const back1 = document.getElementById('back-to-step-1');
            const back2 = document.getElementById('back-to-step-2');
            const s1 = document.getElementById('step-1');
            const s2 = document.getElementById('step-2');
            const s3 = document.getElementById('step-3');
            const form = document.getElementById('adminDriverCreateForm');
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            function showServerErrors(errs) {
                // errs is object: field => [msgs]
                for (const f in errs) {
                    const el = form.querySelector('[name="' + f + '"]');
                    if (el) {
                        // show first message
                        const msg = errs[f] && errs[f].length ? errs[f][0] : 'Invalid';
                        // reuse existing showFieldError if present
                        try { window.showFieldError && window.showFieldError(el, msg); } catch (__) {
                            const div = document.createElement('div'); div.className = 'field-error'; div.textContent = msg; el.parentNode.appendChild(div);
                        }
                    }
                }
            }

            if (back1) back1.addEventListener('click', function () { s2.style.display = 'none'; s1.style.display = 'block'; window.scrollTo({ top: 0, behavior: 'smooth' }); });
            if (back2) back2.addEventListener('click', function () { s3.style.display = 'none'; s2.style.display = 'block'; window.scrollTo({ top: 0, behavior: 'smooth' }); });

            // Step 1 submit via AJAX to create minimal driver
            if (to2) to2.addEventListener('click', async function (e) {
                // client-side validation exists; call it
                if (!window.validateStep1 || !window.validateStep1()) { window.step1.scrollIntoView({ behavior: 'smooth' }); return; }
                // collect step1 fields
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('step', 'personal');
                ['name', 'email', 'phone', 'date_of_birth', 'nid_number', 'present_address', 'permanent_address', 'emergency_contact'].forEach(k => {
                    const el = form.querySelector('[name="' + k + '"]');
                    if (el && el.value) fd.append(k, el.value);
                });
                try {
                    // Submit the full form so server redirects to the driving page; this keeps URL correct on reload.
                    document.getElementById('step').value = 'personal';
                    try { localStorage.setItem('adminCreateDriverStep', 'step-2'); } catch (__) { }
                    form.submit();
                    return;
                } catch (err) { console.error(err); alert('Request failed'); }
            });

            // Step 2 submit via AJAX to update driving info for created driver
            if (to3) to3.addEventListener('click', async function (e) {
                if (!window.validateStep2 || !window.validateStep2()) { window.step2.scrollIntoView({ behavior: 'smooth' }); return; }
                const driverId = document.getElementById('driver_id').value;
                if (!driverId) { alert('Please complete Step 1 first'); return; }
                const url = '/admin/drivers/' + driverId + '/profile';
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('tab', 'driving');
                ['drivers_license', 'drivers_license_expiry', 'driving_state_id', 'reference1_name', 'reference1_relation', 'reference1_contact', 'reference2_name', 'reference2_relation', 'reference2_contact'].forEach(k => {
                    const el = form.querySelector('[name="' + k + '"]');
                    if (el && el.value) fd.append(k, el.value);
                });
                try {
                    const resp = await fetch(url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                    if (resp.status === 422) {
                        const j = await resp.json();
                        if (j.errors) showServerErrors(j.errors);
                        return;
                    }
                    const j = await resp.json();
                    if (j && j.success) {
                        s2.style.display = 'none'; s3.style.display = 'block';
                        try { localStorage.setItem('adminCreateDriverStep', 'step-3'); } catch (__) { }
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    } else {
                        alert('Could not save driving info.');
                    }
                } catch (err) { console.error(err); alert('Request failed'); }
            });

            // Note: final document upload is handled on the separate "create documents" page.
            // Do not intercept the normal form submit here to allow multi-page flow (step submits should post to server and redirect).
        })();
    </script>
    <style>
        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }
    </style>
    <script>
        // Client-side per-field validation for multi-step admin create form.
        (function () {
            const form = document.getElementById('adminDriverCreateForm');
            const step1 = document.getElementById('step-1');
            const step2 = document.getElementById('step-2');
            const step3 = document.getElementById('step-3');
            const to2 = document.getElementById('to-step-2');
            const to3 = document.getElementById('to-step-3');
            const back1 = document.getElementById('back-to-step-1');
            const back2 = document.getElementById('back-to-step-2');

            function clearFieldError(el) {
                const next = el.nextElementSibling;
                if (next && next.classList && next.classList.contains('field-error')) next.remove();
            }

            function showFieldError(el, msg) {
                clearFieldError(el);
                const div = document.createElement('div');
                div.className = 'field-error';
                div.textContent = msg;
                el.parentNode.appendChild(div);
            }

            function validEmail(v) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
            }
            function validPhone(v) {
                return /^[0-9]{10,15}$/.test(v);
            }
            function validNid(v) {
                return v === '' || /^(?:\d{10}|\d{17})$/.test(v);
            }
            function validRefContact(v) {
                return v === '' || /^[0-9]{7,30}$/.test(v);
            }
            function validLicense(v) {
                return true; // Allow any format
            }

            function validateStep1() {
                let ok = true;
                // name
                const nameEl = form.querySelector('input[name="name"]');
                clearFieldError(nameEl);
                if (!nameEl.value.trim()) { showFieldError(nameEl, 'Please enter name'); ok = false; }

                // email
                const emailEl = form.querySelector('input[name="email"]');
                clearFieldError(emailEl);
                if (emailEl.value.trim() && !validEmail(emailEl.value.trim())) { showFieldError(emailEl, 'Please enter a valid email'); ok = false; }

                // phone
                const phoneEl = form.querySelector('input[name="phone"]');
                clearFieldError(phoneEl);
                if (phoneEl && phoneEl.value.trim()) {
                    const digits = phoneEl.value.replace(/\D/g, '');
                    if (!validPhone(digits)) { showFieldError(phoneEl, 'Enter a valid mobile number (10-15 digits)'); ok = false; }
                }

                // dob
                const dobEl = form.querySelector('input[name="date_of_birth"]');
                clearFieldError(dobEl);
                if (dobEl && dobEl.value) {
                    const d = new Date(dobEl.value);
                    const now = new Date();
                    if (isNaN(d.getTime()) || d >= now) { showFieldError(dobEl, 'Enter a valid date of birth'); ok = false; }
                }

                // nid
                const nidEl = form.querySelector('input[name="nid_number"]');
                clearFieldError(nidEl);
                if (nidEl && nidEl.value && !validNid(nidEl.value.trim())) { showFieldError(nidEl, 'NID must be exactly 10 or 17 digits'); ok = false; }

                // emergency_contact
                const ecEl = form.querySelector('input[name="emergency_contact"]');
                clearFieldError(ecEl);
                if (ecEl && ecEl.value && !validRefContact(ecEl.value.trim())) { showFieldError(ecEl, 'Enter a valid emergency contact number'); ok = false; }

                return ok;
            }

            function validateStep2() {
                let ok = true;
                const licenseEl = form.querySelector('input[name="drivers_license"]');
                clearFieldError(licenseEl);
                if (licenseEl && licenseEl.value && !validLicense(licenseEl.value.trim())) { showFieldError(licenseEl, 'Driving licence must be 16 letters or numbers'); ok = false; }

                const expiryEl = form.querySelector('input[name="drivers_license_expiry"]');
                clearFieldError(expiryEl);
                if (expiryEl && expiryEl.value) {
                    const d = new Date(expiryEl.value);
                    const now = new Date();
                    if (isNaN(d.getTime()) || d <= now) { showFieldError(expiryEl, 'Enter a future expiry date'); ok = false; }
                }

                // Reference 1 required together
                const r1name = form.querySelector('input[name="reference1_name"]');
                const r1rel = form.querySelector('input[name="reference1_relation"]');
                const r1contact = form.querySelector('input[name="reference1_contact"]');
                clearFieldError(r1name); clearFieldError(r1rel); clearFieldError(r1contact);
                const anyR1 = (r1name && r1name.value.trim()) || (r1rel && r1rel.value.trim()) || (r1contact && r1contact.value.trim());
                if (anyR1) {
                    if (!r1name.value.trim()) { showFieldError(r1name, 'Reference 1 name is required'); ok = false; }
                    if (!r1rel.value.trim()) { showFieldError(r1rel, 'Reference 1 relation is required'); ok = false; }
                    if (!validRefContact(r1contact.value.trim())) { showFieldError(r1contact, 'Enter a valid contact number for reference 1'); ok = false; }
                } else {
                    // If none provided, still enforce presence of reference1 contact? keep optional but prefer required; we'll require at least name+contact
                }

                const r2contact = form.querySelector('input[name="reference2_contact"]');
                clearFieldError(r2contact);
                if (r2contact && r2contact.value && !validRefContact(r2contact.value.trim())) { showFieldError(r2contact, 'Enter a valid contact number for reference 2'); ok = false; }

                return ok;
            }

            if (to2) to2.addEventListener('click', function (e) {
                if (!validateStep1()) { e.preventDefault(); step1.scrollIntoView({ behavior: 'smooth' }); return; }
                step1.style.display = 'none'; step2.style.display = 'block';
                try { localStorage.setItem('adminCreateDriverStep', 'step-2'); } catch (__) { }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            if (to3) to3.addEventListener('click', function (e) {
                if (!validateStep2()) { e.preventDefault(); step2.scrollIntoView({ behavior: 'smooth' }); return; }
                step2.style.display = 'none'; step3.style.display = 'block';
                try { localStorage.setItem('adminCreateDriverStep', 'step-3'); } catch (__) { }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // On final submit, run both step validations
            if (form) {
                form.addEventListener('submit', function (e) {
                    const ok1 = validateStep1();
                    const ok2 = validateStep2();
                    if (!ok1) { e.preventDefault(); step1.style.display = 'block'; step2.style.display = 'none'; step3.style.display = 'none'; step1.scrollIntoView({ behavior: 'smooth' }); return; }
                    if (!ok2) { e.preventDefault(); step1.style.display = 'none'; step2.style.display = 'block'; step3.style.display = 'none'; step2.scrollIntoView({ behavior: 'smooth' }); return; }
                });
            }

            // When server-side validation fails and returns errors, show the appropriate step.
            document.addEventListener('DOMContentLoaded', function () {
                try {
                    // Restore saved step first, but only if a driver_id exists (we progressed past step1).
                    try {
                        const saved = localStorage.getItem('adminCreateDriverStep');
                        const driverIdEl = document.getElementById('driver_id');
                        const driverId = driverIdEl ? (driverIdEl.value || '').trim() : '';
                        if (!driverId) {
                            // not yet created — clear any stale saved step so create page stays on step-1
                            try { localStorage.removeItem('adminCreateDriverStep'); } catch (__) { }
                        } else if (saved) {
                            step1.style.display = (saved === 'step-1') ? 'block' : 'none';
                            step2.style.display = (saved === 'step-2') ? 'block' : 'none';
                            step3.style.display = (saved === 'step-3') ? 'block' : 'none';
                        }
                    } catch (__) { }

                    const serverErrors = @json($errors->keys());
                    if (serverErrors && serverErrors.length > 0) {
                        // Map known fields to step index
                        const stepMap = {
                            step1: ['name', 'email', 'phone', 'date_of_birth', 'nid_number', 'present_address', 'permanent_address', 'emergency_contact'],
                            step2: ['drivers_license', 'drivers_license_expiry', 'driving_state_id', 'reference1_name', 'reference1_relation', 'reference1_contact', 'reference2_name', 'reference2_relation', 'reference2_contact'],
                            step3: ['license_file', 'nid_file', 'address_file', 'profile_picture']
                        };
                        let target = 'step-1';
                        for (const key of serverErrors) {
                            if (stepMap.step2.indexOf(key) !== -1) { target = 'step-2'; break; }
                            if (stepMap.step3.indexOf(key) !== -1) { target = 'step-3'; break; }
                        }
                        // show target and persist it
                        step1.style.display = (target === 'step-1') ? 'block' : 'none';
                        step2.style.display = (target === 'step-2') ? 'block' : 'none';
                        step3.style.display = (target === 'step-3') ? 'block' : 'none';
                        try { localStorage.setItem('adminCreateDriverStep', target); } catch (__) { }
                        // focus first invalid field
                        const firstField = form.querySelector('[name="' + serverErrors[0] + '"]');
                        if (firstField) { firstField.focus(); }
                    }
                } catch (__) { }
            });
        })();
    </script>
@endsection