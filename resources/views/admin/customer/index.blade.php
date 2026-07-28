@extends('admin.layouts.main')

@section('title', 'Manage Customers')

@section('content')
    @can('customer.view')
        <div class="container-fluid">

            <!-- Page Heading -->
            <h1 class="h3 mb-2 text-gray-800">Customers</h1>

            <!-- DataTable -->
            <div class="card shadow mb-4">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Customer List</h6>

                    <!-- Create Button -->
                    @can('customer.create')
                        <a href="{{ route('admin.customers.create') }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Add Customer
                        </a>
                    @endcan
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle hoverable-rows" id="customersTable" width="100%"
                            cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $index => $customer)
                                    <tr class="clickable-row" data-href="{{ route('admin.customers.show', $customer->id) }}">
                                        <td></td>
                                        <td>{{ $customer->name }}</td>
                                        <td>{{ $customer->email ?? '-' }}</td>
                                        <td>{{ $customer->phone ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge {{ ($customer->status ?? 'inactive') === 'active' ? 'bg-success' : 'bg-secondary' }} text-white">
                                                {{ ucfirst($customer->status ?? 'inactive') }}
                                            </span>
                                        </td>
                                        <td>{{ $customer->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex align-items-center flex-wrap" onclick="event.stopPropagation();">
                                                @can('customer.edit')
                                                    <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                                        class="btn btn-sm btn-primary me-2 mb-2" style="margin-right:8px;"
                                                        data-toggle="tooltip" title="Edit" aria-label="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('customer.delete')
                                                    <button type="button" class="btn btn-sm btn-danger me-2 mb-2 btn-delete-customer"
                                                        style="margin-right:8px;" data-toggle="tooltip" title="Delete"
                                                        aria-label="Delete"
                                                        data-url="{{ route('admin.customers.destroy', $customer->id) }}"
                                                        data-name="{{ $customer->name }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endcan

                                                @can('customer.status_update')
                                                    <form action="{{ route('admin.customers.toggle-status', $customer->id) }}"
                                                        method="POST" style="display:inline-block">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="btn btn-sm {{ ($customer->status ?? 'inactive') === 'active' ? 'btn-warning' : 'btn-success' }} mb-2"
                                                            data-toggle="tooltip"
                                                            title="{{ ($customer->status ?? 'inactive') === 'active' ? 'Deactivate' : 'Activate' }}"
                                                            aria-label="{{ ($customer->status ?? 'inactive') === 'active' ? 'Deactivate' : 'Activate' }}">
                                                            <i
                                                                class="fas {{ ($customer->status ?? 'inactive') === 'active' ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No customers found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            {{-- Footer filters removed --}}
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Delete Confirmation Modal (password) -->
        <div class="modal fade" id="confirmDeleteCustomerModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form id="deleteCustomerForm" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3">This will permanently delete <strong id="deleteCustomerName"></strong>. To confirm,
                            please enter your password.</p>
                        <div class="form-group">
                            <label for="deleteCustomerPassword" class="small text-muted">Admin Password</label>
                            <input type="password" class="form-control" id="deleteCustomerPassword" name="password" required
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
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection

@push('styles')
    <link href="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <style>
        .hoverable-rows tbody tr {
            cursor: pointer;
            transition: background-color .15s ease;
        }

        .hoverable-rows tbody tr:hover {
            background-color: #f8f9fc;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            var table = $('#customersTable').DataTable({
                pageLength: 10,
                order: [
                    [5, 'desc']
                ],
                columnDefs: [{
                    orderable: false,
                    searchable: false,
                    targets: [0, 6]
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

            // row click navigation
            $('#customersTable tbody').on('click', 'tr.clickable-row', function (e) {
                var href = $(this).data('href');
                if (href) {
                    window.location = href;
                }
            });

            // Enable Bootstrap tooltips for icon-only buttons
            if (typeof $.fn.tooltip === 'function') {
                $('[data-toggle="tooltip"]').tooltip();
            }

            // Delete with password modal
            $('.btn-delete-customer').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var url = $(this).data('url');
                var name = $(this).data('name');
                $('#deleteCustomerForm').attr('action', url);
                $('#deleteCustomerName').text(name);
                $('#deleteCustomerPassword').val('');
                $('#confirmDeleteCustomerModal').modal('show');
            });
        });
    </script>
@endpush