@extends('admin.layouts.main')

@section('title', 'Wallet Settings')

@section('content')
    @can('wallet_settings.update')
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Wallet Settings</h1>
                    <div class="text-muted small">Configure driver wallet and payout constraints</div>
                </div>
            </div>

            <div class="card shadow-sm" style="border-radius:14px;">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('admin.wallet-settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="max_settlement_days">Max days for settlement</label>
                            <input id="max_settlement_days" name="max_settlement_days" type="number" min="0" max="365"
                                class="form-control" value="{{ old('max_settlement_days', $settings->max_settlement_days) }}"
                                required>
                            @error('max_settlement_days')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="max_due_amount">Maximum allowed due (driver)</label>
                            <input id="max_due_amount" name="max_due_amount" type="number" step="0.01" min="0"
                                class="form-control" value="{{ old('max_due_amount', $settings->max_due_amount) }}" required>
                            @error('max_due_amount')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="min_cash_withdrawal">Minimum Cash withdrawal amount (driver)</label>
                            <input id="min_cash_withdrawal" name="min_cash_withdrawal" type="number" step="0.01" min="0"
                                class="form-control" value="{{ old('min_cash_withdrawal', $settings->min_cash_withdrawal) }}"
                                required>
                            @error('min_cash_withdrawal')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" style="border-radius:12px;font-weight:700;">Save Settings</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection