@extends('admin.layouts.main')

@section('title', 'Penalty Settings')

@section('content')
    {{-- @can('penalty.view') --}}
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Trip Cancellation Reason Settings -->
        <div class="card mb-4 shadow-sm border-left-primary">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h5 class="m-0 font-weight-bold text-primary">Trip Cancellation Reason Settings</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs mb-4" id="cancellationTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="customer-reasons-tab" data-toggle="tab" href="#customer-reasons" role="tab">Customer Reasons</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="driver-reasons-tab" data-toggle="tab" href="#driver-reasons" role="tab">Driver Reasons</a>
                    </li>
                </ul>

                <div class="tab-content" id="cancellationTabContent">
                    <!-- Customer Reasons -->
                    <div class="tab-pane fade show active" id="customer-reasons" role="tabpanel">
                        <form method="POST" action="{{ route('admin.cancellation-reasons.store') }}" class="mb-4 bg-light p-3 border rounded">
                            @csrf
                            <input type="hidden" name="type" value="customer">
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-6">
                                    <label>Add New Customer Cancellation Reason</label>
                                    <input type="text" name="reason" class="form-control" placeholder="e.g. Change in plan" required>
                                </div>
                                <div class="form-group col-md-2 text-center">
                                    <div class="custom-control custom-switch mb-2">
                                        <input type="checkbox" class="custom-control-input" id="customerActiveSwitch" name="is_active" value="1" checked>
                                        <label class="custom-control-label" for="customerActiveSwitch">Active</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-2 text-center">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="customerPenaltySwitch" name="apply_penalty" value="1">
                                        <label class="custom-control-label" for="customerPenaltySwitch">Apply Penalty</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <button type="submit" class="btn btn-primary btn-block">Add Reason</button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Reason</th>
                                        <th width="100">Status</th>
                                        <th width="120">Penalty</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($customerReasons as $reason)
                                        <tr>
                                            <td>{{ $reason->id }}</td>
                                            <td>
                                                <span id="reason-text-{{ $reason->id }}">{{ $reason->reason }}</span>
                                                <form id="edit-form-{{ $reason->id }}" action="{{ route('admin.cancellation-reasons.update', $reason) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="type" value="customer">
                                                    <div class="input-group input-group-sm mb-2">
                                                        <input type="text" name="reason" class="form-control" value="{{ $reason->reason }}" required>
                                                    </div>
                                                    <div class="custom-control custom-checkbox custom-control-inline">
                                                        <input type="checkbox" class="custom-control-input" id="editPenalty{{ $reason->id }}" name="apply_penalty" value="1" {{ $reason->apply_penalty ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="editPenalty{{ $reason->id }}">Apply Penalty</label>
                                                    </div>
                                                    <div class="mt-2">
                                                        <button class="btn btn-success btn-sm" type="submit"><i class="fas fa-check"></i> Save</button>
                                                        <button class="btn btn-secondary btn-sm" type="button" onclick="toggleEdit({{ $reason->id }})"><i class="fas fa-times"></i> Cancel</button>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.cancellation-reasons.update', $reason) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="reason" value="{{ $reason->reason }}">
                                                    <input type="hidden" name="type" value="customer">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="statusSwitch{{ $reason->id }}" name="is_active" value="1" {{ $reason->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                                        <label class="custom-control-label" for="statusSwitch{{ $reason->id }}">{{ $reason->is_active ? 'Active' : 'Inactive' }}</label>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.cancellation-reasons.update', $reason) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="reason" value="{{ $reason->reason }}">
                                                    <input type="hidden" name="type" value="customer">
                                                    <input type="hidden" name="is_active" value="{{ $reason->is_active ? '1' : '0' }}">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="penaltySwitch{{ $reason->id }}" name="apply_penalty" value="1" {{ $reason->apply_penalty ? 'checked' : '' }} onchange="this.form.submit()">
                                                        <label class="custom-control-label" for="penaltySwitch{{ $reason->id }}">Yes</label>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info" onclick="toggleEdit({{ $reason->id }})">Edit</button>
                                                <form action="{{ route('admin.cancellation-reasons.destroy', $reason) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this reason?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center">No reasons added yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Driver Reasons -->
                    <div class="tab-pane fade" id="driver-reasons" role="tabpanel">
                        <form method="POST" action="{{ route('admin.cancellation-reasons.store') }}" class="mb-4 bg-light p-3 border rounded">
                            @csrf
                            <input type="hidden" name="type" value="driver">
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-6">
                                    <label>Add New Driver Cancellation Reason</label>
                                    <input type="text" name="reason" class="form-control" placeholder="e.g. Vehicle Breakdown" required>
                                </div>
                                <div class="form-group col-md-2 text-center">
                                    <div class="custom-control custom-switch mb-2">
                                        <input type="checkbox" class="custom-control-input" id="driverActiveSwitch" name="is_active" value="1" checked>
                                        <label class="custom-control-label" for="driverActiveSwitch">Active</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-2 text-center">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="driverPenaltySwitch" name="apply_penalty" value="1">
                                        <label class="custom-control-label" for="driverPenaltySwitch">Apply Penalty</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <button type="submit" class="btn btn-primary btn-block">Add Reason</button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Reason</th>
                                        <th width="100">Status</th>
                                        <th width="120">Penalty</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($driverReasons as $reason)
                                        <tr>
                                            <td>{{ $reason->id }}</td>
                                            <td>
                                                <span id="reason-text-{{ $reason->id }}">{{ $reason->reason }}</span>
                                                <form id="edit-form-{{ $reason->id }}" action="{{ route('admin.cancellation-reasons.update', $reason) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="type" value="driver">
                                                    <div class="input-group input-group-sm mb-2">
                                                        <input type="text" name="reason" class="form-control" value="{{ $reason->reason }}" required>
                                                    </div>
                                                    <div class="custom-control custom-checkbox custom-control-inline">
                                                        <input type="checkbox" class="custom-control-input" id="editPenalty{{ $reason->id }}" name="apply_penalty" value="1" {{ $reason->apply_penalty ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="editPenalty{{ $reason->id }}">Apply Penalty</label>
                                                    </div>
                                                    <div class="mt-2">
                                                        <button class="btn btn-success btn-sm" type="submit"><i class="fas fa-check"></i> Save</button>
                                                        <button class="btn btn-secondary btn-sm" type="button" onclick="toggleEdit({{ $reason->id }})"><i class="fas fa-times"></i> Cancel</button>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.cancellation-reasons.update', $reason) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="reason" value="{{ $reason->reason }}">
                                                    <input type="hidden" name="type" value="driver">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="statusSwitch{{ $reason->id }}" name="is_active" value="1" {{ $reason->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                                        <label class="custom-control-label" for="statusSwitch{{ $reason->id }}">{{ $reason->is_active ? 'Active' : 'Inactive' }}</label>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.cancellation-reasons.update', $reason) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="reason" value="{{ $reason->reason }}">
                                                    <input type="hidden" name="type" value="driver">
                                                    <input type="hidden" name="is_active" value="{{ $reason->is_active ? '1' : '0' }}">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="penaltySwitch{{ $reason->id }}" name="apply_penalty" value="1" {{ $reason->apply_penalty ? 'checked' : '' }} onchange="this.form.submit()">
                                                        <label class="custom-control-label" for="penaltySwitch{{ $reason->id }}">Yes</label>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info" onclick="toggleEdit({{ $reason->id }})">Edit</button>
                                                <form action="{{ route('admin.cancellation-reasons.destroy', $reason) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this reason?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center">No reasons added yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function toggleEdit(id) {
                const text = document.getElementById('reason-text-' + id);
                const form = document.getElementById('edit-form-' + id);
                if (text.style.display === 'none') {
                    text.style.display = 'inline';
                    form.style.display = 'none';
                } else {
                    text.style.display = 'none';
                    form.style.display = 'block';
                }
            }
        </script>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Penalty Settings</h1>
                <div class="text-muted small">Configure penalty rules such as late cancellation fees</div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5>Create new penalty rule</h5>
                {{-- @can('penalty.create') --}}
                <form method="POST" action="{{ route('admin.penalty-settings.store') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-5">
                            <label>Penalty Reason/Name</label>
                            <select name="slug" class="form-control" required>
                                <option value="" disabled selected>Select a reason...</option>
                                @foreach($reasons as $slug => $reasonName)
                                    <option value="{{ $slug }}" {{ old('slug') == $slug ? 'selected' : '' }}>{{ $reasonName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Type</label>
                            <select name="type" class="form-control" required>
                                <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Amount</label>
                            <input name="amount" type="number" step="0.01" class="form-control" value="{{ old('amount', 0) }}" required>
                        </div>
                        <div class="form-group col-md-1 d-flex align-items-end mb-3">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="isActiveSwitch" name="is_active" value="1" checked>
                                <label class="custom-control-label" for="isActiveSwitch">Active</label>
                            </div>
                        </div>

                        <div class="form-group col-md-12 mt-2">
                            <button class="btn btn-primary">Create Penalty</button>
                        </div>
                    </div>
                </form>
                {{-- @endcan --}}
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Existing Penalty Rules</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penalties as $penalty)
                                <tr class="{{ $penalty->is_active ? 'table-success' : 'table-secondary' }}">
                                    <td>{{ $penalty->id }}</td>
                                    <td>{{ $penalty->name }}</td>
                                    <td>{{ ucfirst($penalty->type) }}</td>
                                    <td>{{ $penalty->amount }}{{ $penalty->type == 'percentage' ? '%' : ' ' . config('app.currency', 'BDT') }}</td>
                                    <td>{{ $penalty->is_active ? 'Yes' : 'No' }}</td>
                                    <td>
                                        {{-- @can('penalty.edit') --}}
                                            <button class="btn btn-sm btn-outline-secondary" data-toggle="collapse"
                                                data-target="#edit-penalty-{{ $penalty->id }}">Edit</button>
                                        {{-- @endcan --}}
                                        {{-- @can('penalty.delete') --}}
                                            <form method="POST" action="{{ route('admin.penalty-settings.destroy', $penalty) }}"
                                                style="display:inline-block;" onsubmit="return confirm('Delete this penalty?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        {{-- @endcan --}}
                                    </td>
                                </tr>
                                <tr class="collapse-row">
                                    <td colspan="6">
                                        <div id="edit-penalty-{{ $penalty->id }}" class="collapse mt-3 mb-3 pl-3 border-left border-primary">
                                            <form method="POST" action="{{ route('admin.penalty-settings.update', $penalty) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="form-row">
                                                    <div class="form-group col-md-5">
                                                        <label>Penalty Reason/Name</label>
                                                        <select name="slug" class="form-control" required>
                                                            @foreach($reasons as $slug => $reasonName)
                                                                <option value="{{ $slug }}" {{ old('slug', $penalty->slug) == $slug ? 'selected' : '' }}>{{ $reasonName }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label>Type</label>
                                                        <select name="type" class="form-control" required>
                                                            <option value="fixed" {{ $penalty->type == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                            <option value="percentage" {{ $penalty->type == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Amount</label>
                                                        <input name="amount" type="number" step="0.01" class="form-control" value="{{ old('amount', $penalty->amount) }}" required>
                                                    </div>
                                                    <div class="form-group col-md-2 d-flex align-items-center mt-3">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input" id="editActiveSwitch{{ $penalty->id }}" name="is_active" value="1" {{ $penalty->is_active ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="editActiveSwitch{{ $penalty->id }}">Active</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-12 mt-2">
                                                        <button class="btn btn-sm btn-primary">Save Changes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No penalty rules defined yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    {{-- @else
    <div class="container-fluid">
        <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
    </div>
    @endcan --}}
@endsection
