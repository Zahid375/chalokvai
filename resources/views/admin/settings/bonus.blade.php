@extends('admin.layouts.main')

@section('title', 'Bonus Settings')

@section('content')
    @can('bonus.view')
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Bonus Rules</h1>
                <div class="text-muted small">Create rules that reward drivers when conditions are met</div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <h5>Create new bonus rule</h5>
                @can('bonus.create')
                <form method="POST" action="{{ route('admin.bonus-settings.store') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Name</label>
                            <input name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Type</label>
                            <select id="rule-type" name="type" class="form-control">
                                <option value="trips_count">Complete N trips (in period)</option>
                                <option value="avg_rating">Average rating >= X (in rides)</option>
                                <option value="min_earning">Earn at least X amount (in period)</option>
                            </select>
                        </div>
                        

                        <div class="form-group col-md-2">
                            <label>Threshold</label>
                            <input name="threshold" type="number" step="0.01" class="form-control"
                                value="{{ old('threshold', 0) }}">
                        </div>
                        <div class="form-group col-md-2" id="period-block">
                            <label>Period (days)</label>
                            <input id="period-input" name="period_days" type="number" class="form-control"
                                value="{{ old('period_days', 30) }}">
                        </div>
                        <div class="form-group col-md-2" id="rides-block" style="display:none;">
                            <label>Number of rides</label>
                            <input id="rides-input" name="number_of_rides" type="number" class="form-control"
                                value="{{ old('number_of_rides') }}">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Reward</label>
                            <div class="input-group">
                                <select name="reward_type" class="form-control">
                                    <option value="fixed">Fixed</option>
                                    <option value="percentage">Percentage</option>
                                </select>
                                <input name="reward_amount" type="number" step="0.01" class="form-control"
                                    value="{{ old('reward_amount', 0) }}">
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Expires At</label>
                            <input name="expires_at" type="datetime-local" class="form-control" value="{{ old('expires_at') }}">
                        </div>

                        <div class="form-group col-md-12 mt-2">
                            <label>Description</label>
                            <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group col-md-12 mt-2">
                            <button class="btn btn-primary">Create Rule</button>
                        </div>
                    </div>
                @endcan
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Existing Bonus Rules</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Threshold</th>
                                <th>Period / Rides</th>
                                <th>Reward</th>
                                <th>Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rules as $r)
                                <tr class="{{ $r->active ? 'table-success' : 'table-warning' }}">
                                    <td>{{ $r->id }}</td>
                                    <td>{{ $r->name }}</td>
                                    <td>{{ $r->type }}</td>
                                    <td>{{ $r->threshold }}</td>
                                    <td>
                                        <div>Period: {{ $r->period_days !== null ? $r->period_days : 'NA' }}</div>
                                        <div>Rides: {{ $r->number_of_rides !== null ? $r->number_of_rides : 'NA' }}</div>
                                    </td>
                                    <td>{{ $r->reward_amount }}
                                        {{ $r->reward_type == 'percentage' ? '%' : config('app.currency', 'BDT') }}</td>
                                    <td>{{ $r->active ? 'Yes' : 'No' }}</td>
                                    <td>
                                        @can('bonus.edit')
                                            <button class="btn btn-sm btn-outline-secondary" data-toggle="collapse"
                                                data-target="#edit-rule-{{ $r->id }}">Edit</button>
                                        @endcan
                                        @can('bonus.delete')
                                            <form method="POST" action="{{ route('admin.bonus-settings.destroy', $r) }}"
                                                style="display:inline-block;" onsubmit="return confirm('Delete rule?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                                <tr class="collapse-row">
                                    <td colspan="8">
                                        <div id="edit-rule-{{ $r->id }}" class="collapse">
                                            <form method="POST" action="{{ route('admin.bonus-settings.update', $r) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="form-row">
                                                    <div class="form-group col-md-5">
                                                        <label>Name</label>
                                                        <input name="name" class="form-control"
                                                            value="{{ old('name', $r->name) }}" required>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label>Type</label>
                                                        <select name="type" class="form-control">
                                                            <option value="trips_count"
                                                                {{ $r->type == 'trips_count' ? 'selected' : '' }}>
                                                                trips_count
                                                            </option>
                                                            <option value="avg_rating"
                                                                {{ $r->type == 'avg_rating' ? 'selected' : '' }}>avg_rating
                                                            </option>
                                                            <option value="min_earning"
                                                                {{ $r->type == 'min_earning' ? 'selected' : '' }}>
                                                                min_earning
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Active</label>
                                                        <div>
                                                            <input type="checkbox" name="active" value="1"
                                                                {{ $r->active ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2"></div>

                                                    <div class="form-group col-md-2">
                                                        <label>Threshold</label>
                                                        <input name="threshold" type="number" step="0.01"
                                                            class="form-control"
                                                            value="{{ old('threshold', $r->threshold) }}">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Period (days)</label>
                                                        <input id="edit-period-{{ $r->id }}" name="period_days"
                                                            type="number" class="form-control"
                                                            value="{{ old('period_days', $r->period_days) }}">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Number of rides</label>
                                                        <input id="edit-rides-{{ $r->id }}" name="number_of_rides"
                                                            type="number" class="form-control"
                                                            value="{{ old('number_of_rides', $r->number_of_rides) }}"
                                                            placeholder="(used for avg_rating)">
                                                    </div>

                                                    <div class="form-group col-md-4">
                                                        <label>Reward</label>
                                                        <div class="input-group">
                                                            <select name="reward_type" class="form-control">
                                                                <option value="fixed"
                                                                    {{ $r->reward_type == 'fixed' ? 'selected' : '' }}>
                                                                    Fixed
                                                                </option>
                                                                <option value="percentage"
                                                                    {{ $r->reward_type == 'percentage' ? 'selected' : '' }}>
                                                                    Percentage</option>
                                                            </select>
                                                            <input name="reward_amount" type="number" step="0.01"
                                                                class="form-control"
                                                                value="{{ old('reward_amount', $r->reward_amount) }}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label>Expires At</label>
                                                        <input name="expires_at" type="datetime-local" class="form-control"
                                                            value="{{ old('expires_at', optional($r->expires_at)->format('Y-m-d\\TH:i')) }}">
                                                    </div>
                                                    <div class="form-group col-md-8">
                                                        <label>Description</label>
                                                        <textarea name="description" rows="2" class="form-control">{{ old('description', $r->description) }}</textarea>
                                                    </div>

                                                    <div class="form-group col-md-12 mt-2">
                                                        <button class="btn btn-sm btn-primary">Save</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">No bonus rules defined yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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

@push('scripts')
    <script>
        (function() {
            function toggleFields() {
                var type = document.getElementById('rule-type').value;
                var periodBlock = document.getElementById('period-block');
                var ridesBlock = document.getElementById('rides-block');
                if (type === 'avg_rating') {
                    periodBlock.style.display = 'none';
                    ridesBlock.style.display = '';
                } else {
                    periodBlock.style.display = '';
                    ridesBlock.style.display = 'none';
                }
            }
            var sel = document.getElementById('rule-type');
            if (sel) {
                sel.addEventListener('change', toggleFields);
                // init
                toggleFields();
            }
            // For edit collapses: attach toggles for each edit form
            document.querySelectorAll('select[name="type"]').forEach(function(s) {
                s.addEventListener('change', function(e) {
                    var row = s.closest('form').querySelector(
                        'input[name="period_days"], input[name="number_of_rides"]');
                    // we simply don't manage per-edit hide/show here; admin can use fields
                });
            });
        })();
    </script>
@endpush
