@extends('admin.layouts.main')

@section('title', 'Terms & Conditions')

@section('content')
    @can('terms.view')
    <div class="container-fluid">

        <h1 class="h3 mb-2 text-gray-800">User Agreements</h1>
        <div class="mb-4 text-muted">Manage and update customer and driver agreements</div>
        <div class="mb-3">
            <div class="btn-group audience-toggle p-1 bg-white shadow-sm w-50" role="group" aria-label="Audience toggle">
                <button type="button" class="btn btn-outline-primary active" data-audience="customer"
                    id="aud-customer">Customer</button>
                <button type="button" class="btn btn-outline-primary" data-audience="driver" id="aud-driver">Driver</button>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 id="terms-heading" class="m-0 font-weight-bold text-primary">Customer Terms & Conditions</h6>
                @canany(['terms.customer_create', 'terms.driver_create'])
                    <a href="{{ route('admin.terms.create') }}" class="btn btn-primary btn-sm">Create User Agreement</a>
                @endcanany
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning">{{ session('warning') }}</div>
                @endif

                @if(isset($terms) && $terms->count())
                    <div class="table-responsive">
                        <table id="terms-table" class="table table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Terms and conditions</th>
                                    <th>Created</th>
                                    <th>User Type</th>
                                    <th style="width:90px;">Status</th>
                                    <th style="width:140px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($terms as $term)
                                    <tr data-term-id="{{ $term->id }}" data-user-type="{{ $term->user_type }}">
                                        @php
                                            $policySlug = isset($policySlugs[$term->policy_type]) ? $policySlugs[$term->policy_type] : null;
                                            $publicUrl = $policySlug ? url('/' . $term->user_type . '/terms/' . $policySlug) : url('/terms/' . \Illuminate\Support\Str::slug($term->title));
                                        @endphp
                                        <td><a href="{{ $publicUrl }}" target="_blank"
                                                rel="noopener noreferrer">{{ $term->title }}</a></td>
                                        <td style="max-width:560px; white-space:pre-wrap; overflow:hidden; text-overflow:ellipsis;">
                                            {{ Str::limit(strip_tags($term->content), 250) }}</td>
                                        <td>{{ $term->created_at->toDateTimeString() }}</td>
                                        <td class="text-center align-middle">{{ ucfirst($term->user_type) }}</td>
                                        <td class="text-center align-middle">
                                            @if($term->status === 'active')
                                                <span class="badge badge-success term-badge">Active</span>
                                            @else
                                                <span class="badge badge-secondary term-badge">{{ ucfirst($term->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center term-actions align-middle">
                                            <div class="btn-group" role="group" aria-label="term actions">
                                                @can('terms.' . $term->user_type . '_edit')
                                                    <a href="{{ route('admin.terms.edit', $term) }}"
                                                        class="btn btn-sm btn-outline-secondary mr-1 edit-btn" title="Edit">
                                                        <span aria-hidden="true">✎</span>
                                                    </a>
                                                @endcan
                                                @can('terms.' . $term->user_type . '_delete')
                                                    <form method="POST" action="{{ route('admin.terms.destroy', $term) }}"
                                                        onsubmit="return confirm('Delete this term?');" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger mr-2 delete-btn"
                                                            title="Delete">
                                                            <span aria-hidden="true">🗑</span>
                                                        </button>
                                                    </form>
                                                @endcan
                                                @php
                                                    $isActive = $term->status === 'active';
                                                    $toggleTo = $isActive ? 'inactive' : 'active';
                                                @endphp
                                                @can('terms.status_update')
                                                    <form method="POST" action="{{ route('admin.terms.status', $term) }}"
                                                        class="status-toggle-form ml-1" data-term-id="{{ $term->id }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="{{ $toggleTo }}">
                                                        <button type="submit"
                                                            class="btn btn-sm status-toggle-btn {{ $isActive ? 'btn-warning' : 'btn-success' }}"
                                                            title="Toggle status">
                                                            <span aria-hidden="true">{{ $isActive ? '▼' : '▲' }}</span>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No terms found. Click 'Create Terms &amp; Conditions' to add one.</p>
                @endif
            </div>
        </div>

    </div>
    @else
    <div class="container-fluid">
        <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
    </div>
    @endcan
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <style>
        /* Audience toggle pill styling */
        .audience-toggle {
            display: inline-flex;
            background: #f3f6f9;
            padding: 4px;
            border-radius: 16px;
            box-shadow: none;
            gap: 4px;
            position: relative;
            overflow: hidden;
        }

        .audience-toggle .btn {
            flex: 1 1 0;
            flex-basis: 0;
            box-sizing: border-box;
            border: 1px solid transparent;
            /* ensure equal border width for layout */
            border-radius: 12px;
            /* make each button fully rounded */
            padding: 8px 14px;
            font-weight: 600;
            color: #5b6170;
            background: transparent;
            text-align: center;
            transition: background-color .18s ease, color .18s ease, box-shadow .18s ease, transform .12s ease;
        }

        .audience-toggle .btn:hover {
            background: rgba(0, 0, 0, 0.03);
            transform: translateY(-1px);
        }

        .audience-toggle .btn.active,
        .audience-toggle .btn.btn-primary {
            transform: translateY(-1px);
        }

        /* sliding indicator */
        .audience-toggle::before {
            content: '';
            position: absolute;
            left: 4px;
            top: 4px;
            bottom: 4px;
            width: calc(50% - 4px);
            background: var(--bs-primary, #0d6efd);
            border-radius: 12px;
            z-index: 1;
            transition: transform .28s cubic-bezier(.2, .9, .2, 1);
            transform: translateX(0);
        }

        /* move indicator to right when driver selected */
        .audience-toggle.aud-driver::before {
            transform: translateX(calc(100%));
        }

        /* buttons sit above the indicator */
        .audience-toggle .btn {
            z-index: 2;
        }

        /* make primary class rely on indicator for background; keep text white */
        .audience-toggle .btn.btn-primary,
        .audience-toggle .btn.active {
            background: transparent !important;
            color: #fff !important;
        }

        .audience-toggle .btn.active,
        .audience-toggle .btn.btn-primary {
            background-color: var(--bs-primary, #0d6efd) !important;
            color: #fff !important;
            box-shadow: none;
            border-radius: 12px !important;
            /* make active one fully rounded */
            z-index: 2;
            /* keep active above sibling so rounding looks natural */
        }

        .audience-toggle .btn:focus {
            box-shadow: none !important;
        }
    </style>
@endpush

@push('scripts')
    <!-- DataTables (use layout's jQuery to avoid duplicate jQuery instances) -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        jQuery(function ($) {
            // Initialize DataTable on the server-rendered rows (guard against double-init)
            var table;
            // Pre-init: ensure DOM table rows have same number of TDs as THEAD THs
            try {
                var expectedCols = document.querySelectorAll('#terms-table thead th').length || 0;
                if (expectedCols > 0) {
                    document.querySelectorAll('#terms-table tbody tr').forEach(function (row) {
                        var tdCount = row.querySelectorAll('td').length;
                        if (tdCount < expectedCols) {
                            // append missing empty TDs
                            for (var i = tdCount; i < expectedCols; i++) {
                                var td = document.createElement('td');
                                td.innerHTML = '';
                                row.appendChild(td);
                            }
                        }
                    });
                }
            } catch (e) {
                console.warn('Pre-init table repair failed', e);
            }

            if ($.fn.dataTable && $.fn.dataTable.isDataTable('#terms-table')) {
                table = $('#terms-table').DataTable();
            } else {
                table = $('#terms-table').DataTable({
                    responsive: true,
                    destroy: true,
                    autoWidth: false,
                    dom: '<"row"<"col-sm-6"l><"col-sm-6"f>>t<"row"<"col-sm-6"i><"col-sm-6"p>>',
                    pageLength: 5,
                    lengthMenu: [5, 10, 25, 50, 100],
                    columnDefs: [
                        { orderable: false, targets: [3, 4, 5] }
                    ]
                });
            }

            // Utility: update row UI after status change
            function applyRowState(row, newStatus) {
                var $row = $(row);
                var badge = $row.find('.term-badge');
                var toggleForm = $row.find('form.status-toggle-form');
                var toggleBtn = toggleForm.find('.status-toggle-btn');
                var hiddenInput = toggleForm.find('input[name="status"]');
                var editBtn = $row.find('.edit-btn');
                var deleteBtn = $row.find('.delete-btn');

                if (newStatus === 'active') {
                    // active: show badge active, button should be warning + down arrow, next action -> inactive
                    badge.removeClass().addClass('badge badge-success').text('Active');
                    toggleBtn.removeClass().addClass('btn btn-sm status-toggle-btn btn-warning').html('<span aria-hidden="true">▼</span>');
                    hiddenInput.val('inactive');
                    editBtn.addClass('disabled').attr('aria-disabled', 'true');
                    deleteBtn.prop('disabled', true);
                } else {
                    // inactive/draft: show badge secondary, button should be success + up arrow, next action -> active
                    badge.removeClass().addClass('badge badge-secondary').text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
                    toggleBtn.removeClass().addClass('btn btn-sm status-toggle-btn btn-success').html('<span aria-hidden="true">▲</span>');
                    hiddenInput.val('active');
                    editBtn.removeClass('disabled').removeAttr('aria-disabled');
                    deleteBtn.prop('disabled', false);
                }
            }

            // Delegated: handle toggle submit via AJAX
            $(document).on('submit', 'form.status-toggle-form', function (e) {
                e.preventDefault();
                var $form = $(this);
                var termId = $form.data('term-id');
                var action = $form.attr('action');
                var formData = new FormData(this);
                var newStatus = formData.get('status');
                var token = $('meta[name="csrf-token"]').attr('content') || '';

                fetch(action, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: { 'X-CSRF-TOKEN': token }
                }).then(function (resp) {
                    if (!resp.ok) throw new Error('Network');
                    return resp.text();
                }).then(function () {
                    var row = $('tr[data-term-id="' + termId + '"]');
                    if (!row.length) { location.reload(); return; }
                    applyRowState(row, newStatus);
                }).catch(function (err) {
                    console.error('Status toggle failed', err);
                    alert('Failed to update status');
                });
            });

            // On table draw, ensure active rows have actions disabled
            table.on('draw', function () {
                $('#terms-table tbody tr').each(function () {
                    var $row = $(this);
                    var badge = $row.find('.term-badge');
                    if (badge.length && badge.text().trim().toLowerCase() === 'active') {
                        var editBtn = $row.find('.edit-btn');
                        var deleteBtn = $row.find('.delete-btn');
                        if (editBtn.length) { editBtn.addClass('disabled').attr('aria-disabled', 'true'); }
                        if (deleteBtn.length) { deleteBtn.prop('disabled', true); }
                    }
                });
            });

            // Trigger initial draw handler to apply states on first load
            table.draw(false);

            // Diagnostic logging removed.

            // Audience toggle (Customer / Driver) UI behavior
            (function () {
                var audCustomer = $('#aud-customer');
                var audDriver = $('#aud-driver');
                var STORAGE_KEY = 'termsAudience';

                var audContainer = $('.audience-toggle');
                function setActive(audience) {
                    if (audience === 'driver') {
                        audDriver.addClass('active').removeClass('btn-outline-primary').addClass('btn-primary');
                        audCustomer.removeClass('active').removeClass('btn-primary').addClass('btn-outline-primary');
                        audContainer.addClass('aud-driver').removeClass('aud-customer');
                    } else {
                        audCustomer.addClass('active').removeClass('btn-outline-primary').addClass('btn-primary');
                        audDriver.removeClass('active').removeClass('btn-primary').addClass('btn-outline-primary');
                        audContainer.addClass('aud-customer').removeClass('aud-driver');
                    }
                    try { localStorage.setItem(STORAGE_KEY, audience); } catch (e) { }

                    // Update heading and filter table rows by user_type
                    try {
                        var heading = $('#terms-heading');
                        if (heading.length) {
                            heading.text((audience === 'driver') ? 'Driver Terms & Conditions' : 'Customer Terms & Conditions');
                        }
                        // user_type column is index 3 (0-based): Title(0), Terms(1), Created(2), User Type(3), Status(4), Action(5)
                        if (typeof table !== 'undefined' && table) {
                            table.column(3).search(audience).draw();
                        }
                    } catch (err) {
                        console.warn('Failed to update heading/filter:', err);
                    }
                }

                // Initial value from localStorage (default customer)
                try {
                    var saved = localStorage.getItem(STORAGE_KEY) || 'customer';
                    setActive(saved);
                } catch (e) { setActive('customer'); }

                audCustomer.on('click', function () { setActive('customer'); });
                audDriver.on('click', function () { setActive('driver'); });
            })();
        });
    </script>
@endpush