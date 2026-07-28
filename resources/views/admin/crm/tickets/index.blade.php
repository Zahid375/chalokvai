@extends('admin.layouts.main')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: auto !important;
            min-height: 38px;
            padding: 4px 0;
            border-radius: 6px !important;
            border: 1px solid #e3e6f0 !important;
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #4a5568 !important;
            line-height: normal !important;
            padding-left: 12px !important;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .user-avatar-sm {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }
    </style>
@endpush

@section('title', 'Tickets')

@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tickets</h1>
        </div>

        <div class="card shadow-sm mb-4" style="border-radius: 12px; border: none;">
            <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between"
                style="border-top-left-radius: 12px; border-top-right-radius: 12px; border-bottom: 1px solid #f1f5f9;">
                <h6 class="m-0 font-weight-bold text-gray-800" style="font-size: 1rem;">Tickets</h6>
                @can('tickets.create')
                    <a href="{{ route('admin.crm.tickets.create') }}"
                        class="btn btn-primary d-flex align-items-center shadow-sm"
                        style="border-radius:8px; padding: 0.35rem 0.7rem; font-weight: 600; font-size:0.85rem;">
                        <i class="fas fa-plus-circle mr-2"></i> Create Ticket
                    </a>
                @endcan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="ticketsTable" width="100%" cellspacing="0">
                        <thead style="background-color: #f8f9fc;">
                            <tr>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Ticket No <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Customer / Trip <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Subject <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Priority <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Status <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Assign To <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Date <i
                                        class="fas fa-sort float-right text-gray-300"></i></th>
                                <th class="border-0" style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tickets as $ticket)
                                <tr class="ticket-row">
                                    <td class="align-middle font-weight-bold text-primary">{{ $ticket->ticket_no }}</td>
                                    <td class="align-middle">
                                        @if ($ticket->creator)
                                            <div
                                                style="font-size:0.85rem; font-weight:600; color:#1e293b; margin-bottom:2px;">
                                                <i class="fas fa-user text-gray-400 mr-1"></i> {{ $ticket->creator->name }}
                                            </div>
                                        @else
                                            <span class="text-muted" style="font-size:0.8rem;">-</span>
                                        @endif
                                        @if ($ticket->booking_id)
                                            <div style="font-size:0.8rem; color:#64748b;">
                                                <i class="fas fa-route text-gray-400 mr-1"></i> Trip
                                                #{{ $ticket->booking_id }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <div class="text-truncate" style="max-width: 250px;">
                                            {{ $ticket->subject }}
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        @can('tickets.change_priority')
                                            <select class="badge badge-select priority-select" data-id="{{ $ticket->id }}">
                                                <option value="Critical"
                                                    {{ $ticket->priority == 'Critical' ? 'selected' : '' }}>Critical</option>
                                                <option value="High" {{ $ticket->priority == 'High' ? 'selected' : '' }}>High
                                                </option>
                                                <option value="Medium" {{ $ticket->priority == 'Medium' ? 'selected' : '' }}>
                                                    Medium</option>
                                                <option value="Low" {{ $ticket->priority == 'Low' ? 'selected' : '' }}>Low
                                                </option>
                                            </select>
                                        @else
                                            @php
                                                $priColor =
                                                    $ticket->priority == 'Critical'
                                                        ? 'danger'
                                                        : ($ticket->priority == 'High'
                                                            ? 'warning'
                                                            : ($ticket->priority == 'Medium'
                                                                ? 'info'
                                                                : 'secondary'));
                                            @endphp
                                            <span
                                                class="badge badge-soft-{{ $priColor }} border border-{{ $priColor }} text-{{ $priColor }}">
                                                {{ $ticket->priority }}
                                            </span>
                                        @endcan
                                    </td>
                                    <td class="align-middle">
                                        @can('tickets.change_status')
                                            <select class="badge badge-select status-select" data-id="{{ $ticket->id }}">
                                                <option value="Open" {{ $ticket->status == 'Open' ? 'selected' : '' }}>Open
                                                </option>
                                                <option value="In Progress"
                                                    {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress
                                                </option>
                                                <option value="Pending" {{ $ticket->status == 'Pending' ? 'selected' : '' }}>
                                                    Pending</option>
                                                <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>
                                                    Resolved</option>
                                                <option value="Closed" {{ $ticket->status == 'Closed' ? 'selected' : '' }}>
                                                    Closed</option>
                                                <option value="Cancelled"
                                                    {{ $ticket->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        @else
                                            @php
                                                $statMap = [
                                                    'Open' => 'warning',
                                                    'Pending' => 'warning',
                                                    'In Progress' => 'primary',
                                                    'Resolved' => 'success',
                                                    'Closed' => 'success',
                                                    'Cancelled' => 'danger',
                                                ];
                                                $statColor = $statMap[$ticket->status] ?? 'secondary';
                                            @endphp
                                            <span
                                                class="badge badge-soft-{{ $statColor }} border border-{{ $statColor }} text-{{ $statColor }}">
                                                {{ $ticket->status }}
                                            </span>
                                        @endcan
                                    </td>
                                    <td class="align-middle" style="min-width: 180px;">
                                        @can('tickets.assign')
                                            <select class="form-control assign-select shadow-sm" data-id="{{ $ticket->id }}"
                                                style="width: 100%;">
                                                <option value="">-- Unassigned --</option>
                                                @foreach ($assignableUsers as $user)
                                                    <option value="{{ $user->id }}"
                                                        data-avatar="{{ $user->avatar ? asset($user->avatar) : asset('assets/admin/img/undraw_profile_1.svg') }}"
                                                        data-role="{{ $user->roles->first()?->name ?? ucfirst($user->role) }}"
                                                        {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @else
                                            @if ($ticket->assignedUser)
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $ticket->assignedUser->avatar ? asset($ticket->assignedUser->avatar) : asset('assets/admin/img/undraw_profile_1.svg') }}"
                                                        class="user-avatar-sm shadow-sm" alt="Avatar">
                                                    <div class="d-flex flex-column">
                                                        <span class="font-weight-bold text-dark"
                                                            style="font-size:0.85rem; line-height: 1;">{{ $ticket->assignedUser->name }}</span>
                                                        <span class="badge badge-soft-primary px-1 py-0 mt-1"
                                                            style="font-size: 0.65rem; width: fit-content;">{{ $ticket->assignedUser->roles->first()?->name ?? ucfirst($ticket->assignedUser->role) }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <span
                                                    class="badge badge-soft-secondary border border-secondary text-secondary">Unassigned</span>
                                            @endif
                                        @endcan
                                    </td>
                                    <td class="align-middle small text-gray-600">
                                        {{ $ticket->created_at->diffForHumans(['parts' => 2, 'join' => ' ', 'syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW]) }}
                                    </td>
                                    <td class="align-middle text-right">
                                        <div class="dropdown no-arrow">
                                            <a class="dropdown-toggle btn btn-sm btn-link text-gray-400" href="#"
                                                role="button" id="dropdownMenuLink{{ $ticket->id }}"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                                aria-labelledby="dropdownMenuLink{{ $ticket->id }}">
                                                @can('tickets.edit')
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.crm.tickets.edit', $ticket->id) }}">
                                                        <i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i> Edit
                                                    </a>
                                                @endcan
                                                @can('tickets.delete')
                                                    <form action="{{ route('admin.crm.tickets.destroy', $ticket->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash fa-sm fa-fw mr-2 text-danger"></i> Delete
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <style>
            .badge-soft-primary {
                background-color: #dbeafe;
                color: #1e40af;
            }

            .badge-soft-success {
                background-color: #dcfce7;
                color: #166534;
            }

            .badge-soft-warning {
                background-color: #fef9c3;
                color: #854d0e;
            }

            .badge-soft-danger {
                background-color: #fee2e2;
                color: #991b1b;
            }

            .badge-soft-info {
                background-color: #cffafe;
                color: #155e75;
            }

            .badge-soft-secondary {
                background-color: #f3f4f6;
                color: #374151;
            }

            .btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1) !important;
            }

            .ticket-row {
                transition: all 0.2s;
            }

            .ticket-row:hover {
                background-color: #f8fafe !important;
            }

            /* Remove DataTables default borders to match dashboard table */
            table.dataTable.no-footer {
                border-bottom: 1px solid #e3e6f0;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 0.2em 0.5em;
            }

            /* Custom class to make select inputs look like badges */
            .badge-select {
                display: inline-block;
                width: auto;
                height: auto;
                padding: 0.35em 1.4em 0.35em 0.6em !important;
                font-size: 0.75rem;
                font-weight: 700;
                border-radius: 6px !important;
                border: 1px solid transparent;
                /* Replaced by JS colors */
                appearance: none;
                -moz-appearance: none;
                -webkit-appearance: none;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%234a5568' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 6l4 4 4-4'/%3e%3c/svg%3e");
                background-repeat: no-repeat;
                background-position: right 0.3em center;
                background-size: 0.6em 0.6em;
                cursor: pointer;
                transition: all 0.2s;
            }

            .badge-select:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
            }
        </style>
    </div>
@endsection

@push('scripts')
    <!-- Page level plugins -->
    <script src="{{ asset('assets/admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        $(document).ready(function() {
            // Configure Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };

            // Initialize DataTable
            $('#ticketsTable').DataTable({
                "order": [
                    [5, "desc"]
                ] // Sort by date descending by default
            });

            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Function to update select colors based on value
            function updateSelectColor($select, type) {
                let val = $select.val();

                // Remove old soft badge colors
                $select.removeClass(function(index, className) {
                    return (className.match(/(^|\s)badge-soft-\S+/g) || []).join(' ') + ' ' +
                        (className.match(/(^|\s)text-\S+/g) || []).join(' ') + ' ' +
                        (className.match(/(^|\s)border-\S+/g) || []).join(' ');
                });

                let color = 'secondary';

                if (type === 'priority') {
                    if (val === 'Critical') color = 'danger';
                    else if (val === 'High') color = 'warning';
                    else if (val === 'Medium') color = 'info';
                } else if (type === 'status') {
                    if (val === 'Open' || val === 'Pending') color = 'warning';
                    else if (val === 'In Progress') color = 'primary';
                    else if (val === 'Resolved' || val === 'Closed') color = 'success';
                    else if (val === 'Cancelled') color = 'danger';
                }

                $select.addClass(`badge-soft-${color} border border-${color} text-${color}`);
            }

            // Initialize colors on load
            $('.priority-select').each(function() {
                updateSelectColor($(this), 'priority');
            });
            $('.status-select').each(function() {
                updateSelectColor($(this), 'status');
            });

            // Handle Priority Change
            $('.priority-select').change(function() {
                let $select = $(this);
                let ticketId = $select.data('id');
                let val = $select.val();

                updateSelectColor($select, 'priority');

                $.ajax({
                    url: `/admin/crm/tickets/${ticketId}/priority`,
                    type: 'PATCH',
                    data: {
                        _token: csrfToken,
                        priority: val
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Priority updated successfully.');
                    },
                    error: function(xhr) {
                        toastr.error('Error updating priority.');
                    }
                });
            });

            // Handle Status Change
            $('.status-select').change(function() {
                let $select = $(this);
                let ticketId = $select.data('id');
                let val = $select.val();

                updateSelectColor($select, 'status');

                $.ajax({
                    url: `/admin/crm/tickets/${ticketId}/status`,
                    type: 'PATCH',
                    data: {
                        _token: csrfToken,
                        status: val
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Status updated successfully.');
                    },
                    error: function(xhr) {
                        toastr.error('Error updating status.');
                    }
                });
            });

            // Format Select2 Option with Avatar and Role
            function formatUserOption(user) {
                if (!user.id) {
                    return user.text; // Return default layout for placeholder
                }
                var avatarUrl = $(user.element).data('avatar');
                var role = $(user.element).data('role') || '';
                var $userHTML = $(
                    '<div class="d-flex align-items-center">' +
                    '<img src="' + avatarUrl + '" class="user-avatar-sm shadow-sm" />' +
                    '<div class="d-flex flex-column justify-content-center">' +
                    '<span style="line-height: 1;">' + user.text + '</span>' +
                    '<span class="badge badge-soft-primary px-1 py-0 mt-1" style="font-size: 0.65rem; width: fit-content;">' +
                    role + '</span>' +
                    '</div>' +
                    '</div>'
                );
                return $userHTML;
            }

            // Initialize Select2 for Assignee Dropdowns
            $('.assign-select').select2({
                templateResult: formatUserOption,
                templateSelection: formatUserOption,
                minimumResultsForSearch: 5, // Only show search box if there are more than 5 users
                width: 'resolve'
            });

            // Handle Assignee Change
            $('.assign-select').change(function() {
                let ticketId = $(this).data('id');
                let val = $(this).val();

                $.ajax({
                    url: `/admin/crm/tickets/${ticketId}/assignee`,
                    type: 'PATCH',
                    data: {
                        _token: csrfToken,
                        assigned_to: val
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Assignee updated successfully.');
                    },
                    error: function(xhr) {
                        toastr.error('Error updating assignee.');
                    }
                });
            });
        });
    </script>
@endpush
