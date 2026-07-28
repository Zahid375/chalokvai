@extends('admin.layouts.main')

@section('title', 'Create User Agreement')

@section('content')
    <div class="container-fluid">

        <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                <h1 class="h3 mb-0 text-gray-800">Create User Agreement</h1>
                <div class="text-muted">Manage the content shown to users as user agreements.</div>
            </div>
            <div>
                <a href="{{ route('admin.terms.index') }}" class="btn btn-secondary">Back to Terms</a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-warning">{{ session('warning') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(isset($term))
                    <form id="terms-form" method="POST" action="{{ route('admin.terms.update', $term) }}">
                        @csrf
                        @method('PUT')
                @else
                    <form id="terms-form" method="POST" action="{{ route('admin.terms.store') }}">
                        @csrf
                @endif

                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label for="policy_type">Policy Type</label>
                            <select name="policy_type" id="policy_type" class="form-control" required>
                                @php
                                    $selectedPolicy = old('policy_type', isset($term) ? $term->policy_type : '');
                                @endphp
                                <option value="" {{ $selectedPolicy === '' ? 'selected' : '' }} disabled>Select a policy</option>
                                @php
                                    $policies = isset($policyTypes) ? $policyTypes : (new \App\Http\Controllers\Admin\TermsController())->policyTypes();
                                    $availability = $policyAvailability ?? [];
                                @endphp
                                @foreach($policies as $key => $label)
                                    @php
                                        $existsCustomer = isset($availability[$key]) && !empty($availability[$key]['customer']);
                                        $existsDriver = isset($availability[$key]) && !empty($availability[$key]['driver']);
                                    @endphp
                                    <option value="{{ $key }}"
                                            data-exists-customer="{{ $existsCustomer ? 1 : 0 }}"
                                            data-exists-driver="{{ $existsDriver ? 1 : 0 }}"
                                            {{ $selectedPolicy === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <input type="hidden" name="status" value="inactive">
                            <input type="hidden" name="user_type" id="user_type_input" value="{{ old('user_type', isset($term) ? $term->user_type : 'customer') }}">
                        </div>
                    </div>

                        <div class="form-group">
                        <label for="content">User Agreement Content</label>
                        <div id="quill-editor" style="height:420px;">{!! old('content', isset($term) ? $term->content : '') !!}</div>
                        <input type="hidden" id="content_input" name="content" value="{{ old('content', isset($term) ? $term->content : '') }}">
                    </div>

                        @php
                            $initialUserType = old('user_type', isset($term) ? $term->user_type : 'customer');
                            $submitLabel = isset($term)
                                ? sprintf('Update %s Agreement', ucfirst($initialUserType))
                                : sprintf('Save %s Agreement', ucfirst($initialUserType));
                        @endphp
                        <div class="form-group mt-3">
                        <button type="submit" id="submit-agreement-btn" class="btn btn-primary">{{ $submitLabel }}</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        /* Ensure input/select/textarea and Quill editor text is primarily black */
        .card input, .card select, .card textarea, .card .form-control, .card .ql-editor {
            color: #000 !important;
        }
        .card input::placeholder, .card textarea::placeholder {
            color: #000 !important;
            opacity: 0.6;
        }
        /* Make sure disabled fields don't look muted if necessary */
        .card input:disabled, .card textarea:disabled, .card select:disabled {
            color: rgba(0,0,0,0.6) !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing Quill editor');
            var quill = new Quill('#quill-editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'], // toggled buttons
                        ['blockquote', 'code-block'],
                        ['link', 'image', 'video', 'formula'],

                        [{
                            'header': 1
                        }, {
                            'header': 2
                        }], // custom button values
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }, {
                            'list': 'check'
                        }],
                        [{
                            'script': 'sub'
                        }, {
                            'script': 'super'
                        }], // superscript/subscript
                        [{
                            'indent': '-1'
                        }, {
                            'indent': '+1'
                        }], // outdent/indent
                        [{
                            'direction': 'rtl'
                        }], // text direction

                        [{
                            'size': ['small', false, 'large', 'huge']
                        }], // custom dropdown
                        [{
                            'header': [1, 2, 3, 4, 5, 6, false]
                        }],

                        [{
                            'color': []
                        }, {
                            'background': []
                        }], // dropdown with defaults from theme
                        [{
                            'font': []
                        }],
                        [{
                            'align': []
                        }],

                        ['clean']
                    ]
                }
            });

            // expose for inline fallback
            window.quill = quill;

            // Load old content if present (use json_encode to safely embed string)
            var oldContent = {!! json_encode(old('content', '')) !!};
            if (oldContent) {
                quill.root.innerHTML = oldContent;
            }

            // Keep hidden input in sync as the user types, as a fallback
            var hiddenContent = document.getElementById('content_input');
            if (hiddenContent) {
                hiddenContent.value = quill.root.innerHTML;
                quill.on('text-change', function() {
                    hiddenContent.value = quill.root.innerHTML;
                });
            }

            // On form submit: use Fetch to reliably send the Quill HTML (avoids hidden input timing issues)
            var form = document.getElementById('terms-form');
            if (form) {
                form.addEventListener('submit', function(ev) {
                    ev.preventDefault();
                    try {
                        var html = quill.root.innerHTML;
                        console.log('AJAX submitting term, content length:', html.length);
                        document.getElementById('content_input').value = html;

                        var formData = new FormData(form);

                        // Include CSRF token header for Laravel
                        var token = document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content');

                        fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            credentials: 'same-origin',
                            headers: {
                                'X-CSRF-TOKEN': token
                            },
                        }).then(function(response) {
                            if (response.redirected) {
                                window.location.href = response.url;
                                return;
                            }
                            return response.text().then(function(html) {
                                // replace body with returned HTML so flashes/errors are visible
                                document.open();
                                document.write(html);
                                document.close();
                            });
                        }).catch(function(err) {
                            console.error('Fetch submit failed:', err);
                            // Fall back to normal submission
                            form.removeEventListener('submit', arguments.callee);
                            form.submit();
                        });

                    } catch (e) {
                        console.error('Quill AJAX submit handler error:', e);
                        // fallback to native submit
                        form.submit();
                    }
                });
            } else {
                console.warn('Terms form not found on page; submit handler not attached.');
            }

            // Filter policy dropdown based on selected audience (customer/driver).
            (function() {
                var select = document.getElementById('policy_type');
                var userTypeInput = document.getElementById('user_type_input');
                var submitBtn = document.getElementById('submit-agreement-btn');
                var editingPolicy = '{{ isset($term) ? $term->policy_type : '' }}';

                function applyFilter() {
                    try {
                        var audience = (userTypeInput && userTypeInput.value) ? userTypeInput.value : (localStorage.getItem('termsAudience') || 'customer');
                        var items = select ? Array.from(select.querySelectorAll('option')) : [];
                        var visibleCount = 0;
                        items.forEach(function(opt) {
                            if (!opt.value) return; // skip placeholder
                            var existsCustomer = opt.getAttribute('data-exists-customer') === '1';
                            var existsDriver = opt.getAttribute('data-exists-driver') === '1';
                            var hide = false;
                            if (audience === 'customer' && existsCustomer) hide = true;
                            if (audience === 'driver' && existsDriver) hide = true;
                            // allow editing term's own policy even if exists (it's the current record)
                            if (editingPolicy && editingPolicy === opt.value) hide = false;
                            opt.style.display = hide ? 'none' : '';
                            if (!hide) visibleCount++;
                        });

                        if (visibleCount === 0) {
                            if (submitBtn) { submitBtn.disabled = true; }
                            if (select) { select.setCustomValidity('No policies available for the selected audience'); }
                        } else {
                            if (submitBtn) { submitBtn.disabled = false; }
                            if (select) { select.setCustomValidity(''); }
                        }
                    } catch (e) { console.warn('Policy filter failed', e); }
                }

                // initial
                try { applyFilter(); } catch (e) {}

                // react to localStorage audience changes made by index page toggle (user may navigate from there)
                window.addEventListener('storage', function(e) {
                    if (e.key === 'termsAudience') { if (userTypeInput) userTypeInput.value = e.newValue; applyFilter(); }
                });
            })();
        });
    </script>
    <script>
        // If the create form is opened from the index with a selected audience,
        // pick up localStorage value and set the hidden user_type input accordingly.
        (function() {
            try {
                var saved = localStorage.getItem('termsAudience');
                if (saved) {
                    var el = document.getElementById('user_type_input');
                    if (el) el.value = saved;
                    // update submit button label
                    var btn = document.getElementById('submit-agreement-btn');
                    if (btn) {
                        var verb = {{ isset($term) ? 'true' : 'false' }} ? 'Update' : 'Save';
                        btn.textContent = ({{ isset($term) ? 'true' : 'false' }} ? 'Update ' : 'Save ') + saved.charAt(0).toUpperCase() + saved.slice(1) + ' Agreement';
                    }
                }
            } catch (e) { }
        })();
    </script>
@endpush
