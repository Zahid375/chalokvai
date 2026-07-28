@extends('admin.layouts.main')

@section('title', 'Commission & Fees')

@section('content')
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4">
            <div>
                <h2 class="booking-heading mb-1">Commission & Fees</h2>
                <div class="booking-subheading text-muted">Platform commission and fee settings</div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.commission-fees.update') }}">
            @csrf
            @method('PUT')

            <div class="card shadow-sm mb-4">
                <div class="card-header">Platform Commission</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Commission Type</label>
                            <select name="platform_commission_type" class="form-control" required>
                                <option value="percent"
                                    {{ old('platform_commission_type', $settings->platform_commission_type) === 'percent' ? 'selected' : '' }}>
                                    Percent (%)</option>
                                <option value="flat"
                                    {{ old('platform_commission_type', $settings->platform_commission_type) === 'flat' ? 'selected' : '' }}>
                                    Flat (TK)</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Value</label>
                            <input type="number" step="0.01" min="0" name="platform_commission_value"
                                class="form-control"
                                value="{{ old('platform_commission_value', $settings->platform_commission_value) }}"
                                required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-start">
                <button type="submit" class="btn btn-primary">Save Commission &amp; Fees</button>
            </div>
        </form>

    </div>
@endsection
