@extends('admin.layouts.main')

@section('title', 'Manage Drivers')

@section('content')
    @can('driver.view')
        <div class="container-fluid">

            <!-- Page Heading -->
            <h1 class="h3 mb-2 text-gray-800">Drivers</h1>

            <!-- DataTable -->
            <div class="card shadow mb-4">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Driver List</h6>

                    <!-- Create & Import Buttons -->
                    <div class="d-flex" style="gap: 10px;">
                        @can('driver.import')
                            <button type="button" class="btn btn-sm btn-info text-white" data-toggle="modal"
                                data-target="#importDriverModal" id="btnOpenImport">
                                <i class="fas fa-file-excel"></i> Import Driver
                            </button>
                        @endcan

                        @can('driver.create')
                            <a href="{{ route('admin.drivers.create') }}" class="btn btn-sm btn-success">
                                <i class="fas fa-plus"></i> Create Driver
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="driversTable" width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Visibility</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($drivers as $index => $driver)
                                    <tr data-href="{{ route('admin.drivers.show', $driver->id) }}">
                                        <td class="view-driver-row" style="cursor:pointer"></td>
                                        <td class="view-driver-row" style="cursor:pointer">
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold">{{ $driver->name }}</div>
                                                @php
                                                    $profile = $driver->driverProfile;
                                                    $isVerified = false;
                                                    if ($profile) {
                                                        try {
                                                            $isVerified = $profile->isVerified();
                                                        } catch (\Throwable $__) {
                                                            $isVerified = false;
                                                        }
                                                    }
                                                @endphp
                                                <div class="mt-1">
                                                    @if ($isVerified)
                                                        <span class="badge bg-success text-white">Verified</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Not Verified</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="view-driver-row" style="cursor:pointer">{{ $driver->email ?? '-' }}</td>
                                        <td class="view-driver-row" style="cursor:pointer">{{ $driver->phone ?? '-' }}</td>
                                        <td class="view-driver-row" style="cursor:pointer">
                                            <div class="d-flex align-items-center" style="gap:8px;">
                                                <span
                                                    class="badge {{ ($driver->status ?? 'inactive') === 'active' ? 'bg-success' : 'bg-secondary' }} text-white">
                                                    {{ ucfirst($driver->status ?? 'inactive') }}
                                                </span>
                                                @can('driver.status_update')
                                                    <form action="{{ route('admin.drivers.toggle-status', $driver->id) }}" method="POST"
                                                        class="no-row-nav" style="display:inline-block;margin:0;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="btn btn-sm {{ ($driver->status ?? 'inactive') === 'active' ? 'btn-success' : 'btn-warning' }} ms-2"
                                                            data-toggle="tooltip"
                                                            title="{{ ($driver->status ?? 'inactive') === 'active' ? 'Deactivate' : 'Activate' }}"
                                                            aria-label="{{ ($driver->status ?? 'inactive') === 'active' ? 'Deactivate' : 'Activate' }}"
                                                            onclick="event.stopPropagation();">
                                                            <i
                                                                class="fas {{ ($driver->status ?? 'inactive') === 'active' ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                        <td class="view-driver-row" style="cursor:pointer">
                                            @php $online = optional($driver->driverProfile)->online_status; @endphp
                                            <div class="d-inline-flex align-items-center" style="gap:8px;">
                                                <span class="rounded-circle"
                                                    style="display:inline-block;width:10px;height:10px; background: {{ $online ? '#28a745' : '#dc3545' }};"></span>
                                                <span
                                                    class="small {{ $online ? 'text-success' : 'text-danger' }}">{{ $online ? 'Online' : 'Offline' }}</span>
                                                @can('driver.online_update')
                                                    <button type="button"
                                                        class="btn btn-sm btn-toggle-online {{ $online ? 'btn-success' : 'btn-danger' }}"
                                                        data-driver-id="{{ $driver->id }}" data-driver-name="{{ $driver->name }}"
                                                        data-online="{{ $online ? '1' : '0' }}" data-toggle="tooltip"
                                                        title="{{ $online ? 'Set Offline' : 'Set Online' }}"
                                                        aria-label="{{ $online ? 'Set Offline' : 'Set Online' }}"
                                                        onclick="event.stopPropagation();">
                                                        <i class="fas {{ $online ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                                    </button>
                                                @endcan
                                            </div>
                                        </td>
                                        <td class="view-driver-row" style="cursor:pointer">
                                            {{ $driver->created_at->format('d M Y') }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center flex-wrap action-buttons">
                                                @can('driver.edit')
                                                    <a href="{{ route('admin.drivers.show', $driver->id) }}"
                                                        class="btn btn-sm btn-primary me-2 mb-2" style="margin-right:8px;"
                                                        onclick="event.stopPropagation();">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('driver.delete')
                                                    <button type="button" class="btn btn-sm btn-danger me-2 mb-2 btn-delete-driver"
                                                        style="margin-right:8px;"
                                                        data-url="{{ route('admin.drivers.destroy', $driver->id) }}"
                                                        data-name="{{ $driver->name }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No drivers found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            {{-- Removed column filters footer --}}
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Delete Confirmation Modal (password) -->
        <div class="modal fade" id="confirmDeleteDriverModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form id="deleteDriverForm" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3">This will permanently delete <strong id="deleteDriverName"></strong>. To confirm,
                            please enter your password.</p>
                        <div class="form-group">
                            <label for="deleteDriverPassword" class="small text-muted">Admin Password</label>
                            <input type="password" class="form-control" id="deleteDriverPassword" name="password" required
                                autocomplete="current-password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Toggle Online Confirmation Modal -->
        <div class="modal fade" id="confirmToggleOnlineModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form id="toggleOnlineForm" method="POST" class="modal-content" action="#">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Status Change</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3" id="toggleOnlineText"></p>
                        <input type="hidden" name="online_status" id="toggleOnlineValue" value="">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="confirmToggleOnlineBtn">Confirm</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Import excel modal -->
        <div class="modal fade" id="importDriverModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
            data-keyboard="false">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Drivers</h5>
                        <button type="button" class="close btn-close-import" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <!-- Step 1: Upload -->
                        <div id="importStep1">
                            <p>Select an Excel file (.xlsx, .xls) to import new drivers. Duplicates based on NID will be
                                automatically skipped.</p>
                            <div class="custom-file mb-3">
                                <input type="file" class="custom-file-input" id="driverExcelFile" accept=".xlsx, .xls, .csv">
                                <label class="custom-file-label" for="driverExcelFile">Choose file...</label>
                            </div>
                            <div id="importFileError" class="text-danger small mb-2" style="display:none;"></div>
                            <button type="button" class="btn btn-primary" id="btnPreviewImport">Analyze File</button>
                        </div>

                        <!-- Step 2: Processing & Progress -->
                        <div id="importStep2" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="m-0 font-weight-bold text-primary" id="importStatusText">Found 0 new drivers...</h6>
                                <span id="importProgressText" class="font-weight-bold">0 / 0</span>
                            </div>
                            <div class="progress mb-3" style="height: 20px;">
                                <div id="importProgressBar"
                                    class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                    role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                                    aria-valuemax="100">0%</div>
                            </div>
                            <button type="button" class="btn btn-success mb-3" id="btnStartImport">Start Import</button>

                            <!-- Recently created list -->
                            <div id="importedListContainer"
                                style="display:none; max-height: 200px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 5px; padding: 10px;">
                                <ul id="importedDriversList" class="list-unstyled mb-0">
                                    <!-- appended via js -->
                                </ul>
                            </div>
                        </div>

                        <!-- Step 3: Success -->
                        <div id="importStep3" style="display:none;" class="text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                            </div>
                            <h4 class="text-success font-weight-bold mb-3">Import Complete!</h4>
                            <p id="importFinalText">Successfully imported 0 drivers.</p>

                            <!-- Skipped list display -->
                            <div id="skippedDriversSection" style="display:none; text-align: left; margin-top: 20px;">
                                <h6 class="font-weight-bold text-danger"><i class="fas fa-exclamation-triangle"></i> Skipped Drivers (Duplicates or Invalid)</h6>
                                <div style="max-height: 250px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 5px; padding: 0;">
                                    <table class="table table-sm table-bordered table-striped mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>SL</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Reason</th>
                                            </tr>
                                        </thead>
                                        <tbody id="skippedDriversTableBody">
                                            <!-- Appended via JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <button type="button" class="btn btn-primary mt-3" onclick="window.location.reload();">Done &
                                Refresh</button>
                        </div>
                    </div>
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
    <link href="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <style>
        #driversTable tbody tr.clickable-row {
            cursor: pointer;
        }

        #driversTable tbody tr.clickable-row:hover {
            background-color: #f8f9fa;
        }

        /* Ensure action buttons stay on a single row */
        .action-buttons {
            display: flex !important;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: nowrap !important;
            white-space: nowrap;
        }

        .action-buttons>* {
            margin-bottom: 0 !important;
        }

        /* Reduce button horizontal padding so icons fit better */
        .action-buttons .btn-sm {
            padding: 0.35rem 0.45rem;
            min-width: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Allow the actions column to scroll horizontally on very small screens */
        td .action-buttons {
            overflow-x: auto;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            var table = $('#driversTable').DataTable({
                pageLength: 10,
                order: [
                    [6, 'desc']
                ],
                columnDefs: [{
                    orderable: false,
                    searchable: false,
                    targets: [0, 7]
                }]
            });

            table.on('order.dt search.dt draw.dt', function () {
                table.column(0, {
                    search: 'applied',
                    order: 'applied',
                    page: 'current'
                })
                    .nodes().each(function (cell, i) {
                        cell.innerHTML = i + 1 + table.page.info().start;
                    });
            }).draw();

            // Enable Bootstrap tooltips (needs to be re-initialized on draw if using pagination, but simple delegation handles clicks)
            // Ideally: re-init tooltips on draw
            table.on('draw', function () {
                if (typeof $.fn.tooltip === 'function') {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });
            if (typeof $.fn.tooltip === 'function') {
                $('[data-toggle="tooltip"]').tooltip();
            }

            // Row navigation (Bind only to specific cells)
            $('#driversTable tbody').on('click', '.view-driver-row', function (e) {
                // Double check: if clicking an interactive element inside the cell (rare but possible)
                if ($(e.target).closest('a, button, input').length) return;

                // Find the parent TR to get the data-href
                var tr = $(this).closest('tr');
                var href = tr.data('href');
                if (href) {
                    window.location = href;
                }
            });

            // Delegate Delete event to table body (Handles pagination/sorting)
            $('#driversTable tbody').on('click', '.btn-delete-driver', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var url = $(this).data('url');
                var name = $(this).data('name');
                $('#deleteDriverForm').attr('action', url);
                $('#deleteDriverName').text(name);
                $('#deleteDriverPassword').val('');
                $('#confirmDeleteDriverModal').modal('show');
            });

            // Delegate Toggle Online event
            $('#driversTable tbody').on('click', '.btn-toggle-online', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const driverId = $(this).data('driver-id');
                const driverName = $(this).data('driver-name');
                const isOnline = $(this).data('online') === 1 || $(this).data('online') === '1';
                $('#toggleOnlineText').text(
                    `Are you sure you want to set ${driverName} ${isOnline ? 'Offline' : 'Online'}?`);
                $('#confirmToggleOnlineModal').modal('show');

                const actionTemplate =
                    "{{ route('admin.drivers.update-online-status', ['id' => '__ID__']) }}";
                const formAction = actionTemplate.replace('__ID__', driverId);
                $('#toggleOnlineForm').attr('action', formAction);
                $('#toggleOnlineValue').val(isOnline ? 0 : 1);
            });

            // --- IMPORT LOGIC ---
            let validRowsForImport = [];
            let skippedRowsFromPreview = [];
            let totalToImport = 0;
            let currentImportIndex = 0;

            // Handle file input label update
            $('.custom-file-input').on('change', function () {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
                $('#importFileError').hide();
            });

            // Reset modal on open
            $('#btnOpenImport').on('click', function () {
                $('#importStep1').show();
                $('#importStep2, #importStep3').hide();
                $('#driverExcelFile').val('');
                $('.custom-file-label').html('Choose file...');
                validRowsForImport = [];
                skippedRowsFromPreview = [];
                currentImportIndex = 0;
                $('#importedDriversList').empty();
                $('#skippedDriversTableBody').empty();
                $('#skippedDriversSection').hide();
                $('#importedListContainer').hide();
                $('#btnStartImport').show();
                $('.btn-close-import').show();
            });

            // Step 1: Preview / Analyze file
            $('#btnPreviewImport').on('click', function () {
                let file = $('#driverExcelFile')[0].files[0];
                if (!file) {
                    $('#importFileError').text('Please select a file to import.').show();
                    return;
                }

                let formData = new FormData();
                formData.append('file', file);
                formData.append('_token', '{{ csrf_token() }}');

                let btn = $(this);
                let origText = btn.html();
                btn.html('<i class="fas fa-spinner fa-spin"></i> Analyzing...').prop('disabled', true);
                $('#importFileError').hide();

                $.ajax({
                    url: '{{ route("admin.drivers.import.preview") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (res) {
                        btn.html(origText).prop('disabled', false);
                        if (res.success) {
                            validRowsForImport = res.valid_rows;
                            skippedRowsFromPreview = res.skipped_rows || [];
                            totalToImport = res.count;

                            if (totalToImport === 0) {
                                $('#importFileError').text('Found 0 new valid drivers. They might be duplicates or missing required fields (Name, Phone, NID).').show();
                                return;
                            }

                            $('#importStep1').hide();
                            $('#importStep2').show();
                            $('#importStatusText').text(`Found ${totalToImport} new valid drivers to import.`);
                            $('#importProgressText').text(`0 / ${totalToImport}`);
                            $('#importProgressBar').css('width', '0%').text('0%').attr('aria-valuenow', 0);
                        } else {
                            $('#importFileError').text(res.message || 'Failed to analyze file.').show();
                        }
                    },
                    error: function (xhr) {
                        btn.html(origText).prop('disabled', false);
                        let msg = 'An error occurred during file analysis.';
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        $('#importFileError').text(msg).show();
                    }
                });
            });

            // Step 2: Start Chunked Import
            $('#btnStartImport').on('click', function () {
                $(this).hide();
                $('.btn-close-import').hide(); // Disable closing during import
                $('#importedListContainer').show();
                $('#importStatusText').text('Importing data, please wait...');

                importNextRow();
            });

            function importNextRow() {
                if (currentImportIndex >= totalToImport) {
                    // Done!
                    $('#importStep2').hide();
                    $('#importStep3').show();
                    $('#importFinalText').text(`Successfully imported ${totalToImport} drivers.`);

                    if (skippedRowsFromPreview.length > 0) {
                        $('#skippedDriversSection').show();
                        $('#skippedDriversTableBody').empty();
                        skippedRowsFromPreview.forEach(function(row) {
                            $('#skippedDriversTableBody').append(`
                                <tr>
                                    <td>${row.sl}</td>
                                    <td>${row.name}</td>
                                    <td>${row.phone}</td>
                                    <td><span class="badge badge-warning">${row.reason}</span></td>
                                </tr>
                            `);
                        });
                    }

                    return;
                }

                let rowData = validRowsForImport[currentImportIndex];
                rowData['_token'] = '{{ csrf_token() }}';

                $.ajax({
                    url: '{{ route("admin.drivers.import.row") }}',
                    type: 'POST',
                    data: rowData,
                    success: function (res) {
                        if (res.success) {
                            let driverHtml = `<li><i class="fas fa-check text-success mr-2"></i> <strong>${res.driver.name}</strong> (${res.driver.phone})</li>`;
                            $('#importedDriversList').prepend(driverHtml);
                        } else {
                            // Log skip but don't halt
                            let driverHtml = `<li><i class="fas fa-exclamation-triangle text-warning mr-2"></i> Skipped ${rowData.name}: ${res.message}</li>`;
                            $('#importedDriversList').prepend(driverHtml);
                            
                            // Also add to the final skipped table
                            skippedRowsFromPreview.push({
                                sl: rowData.sl || '-',
                                name: rowData.name,
                                phone: rowData.phone,
                                reason: 'API Rejected'
                            });
                        }
                    },
                    error: function (xhr) {
                        let msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server Error';
                        let driverHtml = `<li><i class="fas fa-times text-danger mr-2"></i> Failed ${rowData.name}: ${msg}</li>`;
                        $('#importedDriversList').prepend(driverHtml);

                        // Also add to the final skipped table
                        skippedRowsFromPreview.push({
                            sl: rowData.sl || '-',
                            name: rowData.name,
                            phone: rowData.phone,
                            reason: 'API Error'
                        });
                    },
                    complete: function () {
                        currentImportIndex++;
                        updateProgress();
                        // Import next one sequentially
                        importNextRow();
                    }
                });
            }

            function updateProgress() {
                let percent = Math.round((currentImportIndex / totalToImport) * 100);
                $('#importProgressBar').css('width', percent + '%').text(percent + '%').attr('aria-valuenow', percent);
                $('#importProgressText').text(`${currentImportIndex} / ${totalToImport}`);
            }

        });
    </script>
@endpush