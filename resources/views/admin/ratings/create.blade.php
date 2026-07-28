@extends('admin.layouts.main')

@section('title', 'Give Rating')

@section('content')
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Give Rating</h1>
                <div class="text-muted small">Create a new rating for a customer or a driver</div>
            </div>
            <a href="{{ route('admin.ratings.index') }}" class="btn btn-light">Back to Ratings</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.ratings.update') }}">
                    @csrf

                    <div class="form-group">
                        <label for="roleSelect">Role</label>
                        <select id="roleSelect" name="role" class="form-control" required>
                            <option value="customer">Customer</option>
                            <option value="driver">Driver</option>
                        </select>
                    </div>

                    <div class="form-group" id="userSelectWrapper">
                        <label for="userSelect">Select User</label>
                        <select id="userSelect" name="user_id" class="form-control" required>
                            <optgroup label="Customers">
                                @foreach ($customers as $c)
                                    <option data-role="customer" value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Drivers">
                                @foreach ($drivers as $d)
                                    <option data-role="driver" value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="scoreInput">Rating (0.0 - 5.0)</label>
                        <input id="scoreInput" name="score" type="number" step="0.1" min="0" max="5"
                            class="form-control" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" style="border-radius:12px;font-weight:700;"><i
                                class="fas fa-star mr-2"></i>Save Rating</button>
                        <a href="{{ route('admin.ratings.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            (function() {
                const roleSelect = document.getElementById('roleSelect');
                const userSelect = document.getElementById('userSelect');

                // Data arrays generated from server-side collections
                const customersData = @json($customers->map(fn($c) => ['id' => $c->id, 'text' => $c->name]));
                const driversData = @json($drivers->map(fn($d) => ['id' => $d->id, 'text' => $d->name]));

                function initSelect2() {
                    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
                        jQuery('#userSelect').select2({
                            theme: 'bootstrap4',
                            width: '100%',
                            placeholder: 'Choose a user',
                            dropdownAutoWidth: true,
                            allowClear: true
                        });
                    }
                }

                function populate(role) {
                    const data = role === 'driver' ? driversData : customersData;
                    // Clear native options
                    while (userSelect.firstChild) userSelect.removeChild(userSelect.firstChild);

                    // Append options
                    data.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.text = item.text;
                        userSelect.appendChild(opt);
                    });

                    // If Select2 active, tell it to rebuild and select first
                    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
                        jQuery('#userSelect').val(null).trigger('change');
                        // Open the dropdown optionally? we won't open automatically
                    } else {
                        if (userSelect.options.length) userSelect.value = userSelect.options[0].value;
                    }
                }

                initSelect2();
                // initial populate
                populate(roleSelect.value);

                roleSelect.addEventListener('change', function() {
                    populate(this.value);
                });
            })();
        </script>
    @endpush

    @push('styles')
        <!-- Select2 CSS + Bootstrap 4 theme -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.3/dist/select2-bootstrap4.min.css"
            rel="stylesheet" />
        <style>
            /* Make the Select2 control match the .form-control (rating input) border and sizing */
            .select2-container--bootstrap4 .select2-selection {
                border: 1px solid #ced4da !important;
                border-radius: .25rem !important;
                min-height: 38px !important;
                background: #fff !important;
                padding: .375rem .75rem !important;
                display: flex;
                align-items: center;
            }

            .select2-container--bootstrap4 .select2-selection__rendered {
                line-height: 1.5 !important;
                color: #495057 !important;
            }
        </style>
    @endpush
@endsection
