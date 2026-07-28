@extends('admin.layouts.main')

@section('title', 'Send SMS')

@section('content')
    @can('sms.view')
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Send SMS</h1>
                @can('sms.send_non_user')
                    <button class="btn btn-success" onclick="openNonUserSmsModal()">
                        <i class="fas fa-plus-circle"></i> Send SMS Non-User
                    </button>
                @endcan
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <ul class="nav nav-tabs card-header-tabs" id="smsTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="customers-tab" data-toggle="tab" href="#customers" role="tab"
                                aria-controls="customers" aria-selected="true">Customers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="drivers-tab" data-toggle="tab" href="#drivers" role="tab"
                                aria-controls="drivers" aria-selected="false">Drivers</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="smsTabsContent">
                        <!-- Customers Tab -->
                        <div class="tab-pane fade show active" id="customers" role="tabpanel" aria-labelledby="customers-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="m-0 font-weight-bold text-primary">Customer List</h6>
                                @can('sms.send_bulk_customer')
                                    <button class="btn btn-primary btn-sm" onclick="openBulkSmsModal('customer')">
                                        <i class="fas fa-paper-plane"></i> Bulk SMS to All Customers
                                    </button>
                                @endcan
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="customersTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($customers as $customer)
                                            <tr>
                                                <td>{{ $customer->name }}</td>
                                                <td>{{ $customer->phone ?? 'N/A' }}</td>
                                                <td>
                                                    @if($customer->phone)
                                                        @can('sms.send_individual')
                                                            <button class="btn btn-sm btn-info"
                                                                onclick="openSingleSmsModal('{{ $customer->phone }}', '{{ $customer->name }}')">
                                                                <i class="fas fa-sms"></i> Send SMS
                                                            </button>
                                                        @endcan
                                                    @else
                                                        <span class="badge badge-secondary">No Phone</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Drivers Tab -->
                        <div class="tab-pane fade" id="drivers" role="tabpanel" aria-labelledby="drivers-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="m-0 font-weight-bold text-primary">Driver List</h6>
                                @can('sms.send_bulk_driver')
                                    <button class="btn btn-primary btn-sm" onclick="openBulkSmsModal('driver')">
                                        <i class="fas fa-paper-plane"></i> Bulk SMS to All Drivers
                                    </button>
                                @endcan
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="driversTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($drivers as $driver)
                                            <tr>
                                                <td>{{ $driver->name }}</td>
                                                <td>{{ $driver->phone ?? 'N/A' }}</td>
                                                <td>
                                                    @if($driver->phone)
                                                        @can('sms.send_individual')
                                                            <button class="btn btn-sm btn-info"
                                                                onclick="openSingleSmsModal('{{ $driver->phone }}', '{{ $driver->name }}')">
                                                                <i class="fas fa-sms"></i> Send SMS
                                                            </button>
                                                        @endcan
                                                    @else
                                                        <span class="badge badge-secondary">No Phone</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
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

    <!-- Single SMS Modal -->
    <div class="modal fade" id="singleSmsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="singleSmsForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Send SMS to <span id="recipientName"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="phone" id="recipientPhone">
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" name="message" rows="4" required
                                placeholder="Type your message here..."></textarea>
                            <small class="text-muted"><span id="charCount">0</span> characters. Standard SMS is 160
                                characters.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="btnSendSingle">Send Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk SMS Modal -->
    <div class="modal fade" id="bulkSmsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="bulkSmsForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Send Bulk SMS to <span id="targetRole"></span>s</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="role" id="bulkRole">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> This will send an SMS to all <span
                                id="targetRoleLabel"></span>s with a phone number.
                        </div>
                        <div class="form-group">
                            <label for="bulkMessage">Message</label>
                            <textarea class="form-control" name="message" id="bulkMessage" rows="4" required
                                placeholder="Type your bulk message here..."></textarea>
                            <small class="text-muted"><span id="bulkCharCount">0</span> characters. Standard SMS is 160
                                characters.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="btnSendBulk">Send to All</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Non-User SMS Modal -->
    <div class="modal fade" id="nonUserSmsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="nonUserSmsForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Send SMS to Non-User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nonUserPhone">Mobile Number (e.g. 01XXXXXXXXX)</label>
                            <input type="text" class="form-control" name="phone" id="nonUserPhone" required
                                pattern="01[3-9][0-9]{8}" maxlength="11" placeholder="Enter 11-digit mobile number">
                            <small class="form-text text-muted">Must be a valid Bangladesh mobile number.</small>
                        </div>
                        <div class="form-group">
                            <label for="nonUserMessage">Message</label>
                            <textarea class="form-control" name="message" id="nonUserMessage" rows="4" required
                                placeholder="Type your message here..."></textarea>
                            <small class="text-muted"><span id="nonUserCharCount">0</span> characters. Standard SMS is 160
                                characters.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="btnSendNonUser">Send Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <style>
        .nav-tabs.card-header-tabs .nav-link.active {
            background-color: #fff;
            border-bottom-color: transparent;
            font-weight: bold;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('#customersTable').DataTable();
            $('#driversTable').DataTable();

            // Character count for single SMS
            $('#singleSmsForm textarea').on('input', function () {
                $('#charCount').text($(this).val().length);
            });

            // Character count for bulk SMS
            $('#bulkMessage').on('input', function () {
                $('#bulkCharCount').text($(this).val().length);
            });

            // Handle Single SMS Submission
            $('#btnSendSingle').on('click', function (e) {
                const form = $('#singleSmsForm');
                if (!form[0].checkValidity()) {
                    form[0].reportValidity();
                    return;
                }

                const btn = $(this);
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');

                $.ajax({
                    url: "{{ route('admin.sms.send') }}",
                    method: "POST",
                    data: form.serialize(),
                    success: function (response) {
                        $('#singleSmsModal').modal('hide');
                        Swal.fire('Success', response.message, 'success');
                        form[0].reset();
                        $('#charCount').text('0');
                    },
                    error: function (xhr) {
                        Swal.fire('Error', xhr.responseJSON.message || 'Failed to send SMS', 'error');
                    },
                    complete: function () {
                        btn.prop('disabled', false).text('Send Now');
                    }
                });
            });

            // Handle Bulk SMS Submission
            $('#btnSendBulk').on('click', function (e) {
                const form = $('#bulkSmsForm');
                if (!form[0].checkValidity()) {
                    form[0].reportValidity();
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to send a bulk SMS. This might take a moment.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, send it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const btn = $(this);
                        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing Bulk SMS...');

                        $.ajax({
                            url: "{{ route('admin.sms.bulk-send') }}",
                            method: "POST",
                            data: form.serialize(),
                            success: function (response) {
                                $('#bulkSmsModal').modal('hide');
                                Swal.fire('Completed', response.message, 'success');
                                form[0].reset();
                                $('#bulkCharCount').text('0');
                            },
                            error: function (xhr) {
                                Swal.fire('Error', xhr.responseJSON.message || 'Failed to process bulk SMS', 'error');
                            },
                            complete: function () {
                                btn.prop('disabled', false).text('Send Now');
                            }
                        });
                    }
                });
            });
        });

        function openSingleSmsModal(phone, name) {
            $('#recipientPhone').val(phone);
            $('#recipientName').text(name);
            $('#singleSmsModal').modal('show');
        }

        function openBulkSmsModal(role) {
            $('#bulkRole').val(role);
            $('#targetRole').text(role.charAt(0).toUpperCase() + role.slice(1));
            $('#targetRoleLabel').text(role);
            $('#bulkSmsModal').modal('show');
        }
        function openNonUserSmsModal() {
            $('#nonUserSmsForm')[0].reset();
            $('#nonUserCharCount').text('0');
            $('#nonUserSmsModal').modal('show');
        }

        // Handle Non-User SMS Submission
        $('#btnSendNonUser').on('click', function (e) {
            const form = $('#nonUserSmsForm');
            if (!form[0].checkValidity()) {
                form[0].reportValidity();
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');

            $.ajax({
                url: "{{ route('admin.sms.send') }}",
                method: "POST",
                data: form.serialize(),
                success: function (response) {
                    $('#nonUserSmsModal').modal('hide');
                    Swal.fire('Success', response.message, 'success');
                },
                error: function (xhr) {
                    Swal.fire('Error', xhr.responseJSON.message || 'Failed to send SMS', 'error');
                },
                complete: function () {
                    btn.prop('disabled', false).text('Send Now');
                }
            });
        });

        // Non-user character count
        $('#nonUserMessage').on('input', function () {
            $('#nonUserCharCount').text($(this).val().length);
        });
    </script>
@endpush