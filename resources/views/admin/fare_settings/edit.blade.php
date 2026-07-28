@extends('admin.layouts.main')

@section('title', 'Fare Settings')

@section('content')
    @can('fare.view')
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4">
                <div>
                    <h2 class="booking-heading mb-1">Fare Settings</h2>
                    <div class="booking-subheading text-muted">Configure base fares and multipliers</div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.fare-settings.update') }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6">
                        {{-- Base fares removed; use Hourly Rates card on the left for per-hour pricing --}}

                        <div class="card shadow-sm mb-4">
                            <div class="card-header">Hourly Rates (per hour for first 12 hours)</div>
                            <div class="card-body">
                                <div class="row">
                                    @php $hrs = old('hourly_rates', $settings->hourly_rates ?? array_fill(0, 12, $settings->base_hourly)); @endphp
                                    @for ($i = 0; $i < 12; $i++)
                                        <div class="col-6 mb-3">
                                            <label class="form-label">Hour {{ $i + 1 }}</label>
                                            <input type="number" step="0.01" min="0" name="hourly_rates[]" class="form-control"
                                                value="{{ $hrs[$i] ?? 200 }}" required>
                                        </div>
                                    @endfor
                                </div>
                                <div class="text-muted small mt-2">Provide a per-hour rate for hours 1–12. For durations beyond
                                    12 hours the 12th hour rate will be used.</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header">Outstation Rates</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Per-day Rate</label>
                                    <input type="number" step="0.01" min="0" name="outstation_per_day" class="form-control"
                                        value="{{ old('outstation_per_day', $settings->outstation_per_day) }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">One-way Charge (BDT)</label>
                                    <input type="number" step="0.01" min="0" name="outstation_one_way_charge"
                                        class="form-control"
                                        value="{{ old('outstation_one_way_charge', $settings->outstation_one_way_charge) }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Outstation Overtime Rate (per min)</label>
                                    <input type="number" step="0.01" min="0" name="outstation_overtime_rate"
                                        class="form-control"
                                        value="{{ old('outstation_overtime_rate', $settings->outstation_overtime_rate) }}">
                                </div>
                                <div class="text-muted small">Outstation per-day rate will be used to compute outstation
                                    pricing. One-way charge is an absolute amount added to the trip total. Overtime rate applies to specific durations (like 18h).</div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header">Other Markups</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Plus Tier Markup (0 - 1)</label>
                                    <input type="number" step="0.01" min="0" max="1" name="plus_tier_markup"
                                        class="form-control" value="{{ old('plus_tier_markup', $settings->plus_tier_markup) }}"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">One-way Discount (0 - 1)</label>
                                    <input type="number" step="0.01" min="0" max="1" name="one_way_discount"
                                        class="form-control" value="{{ old('one_way_discount', $settings->one_way_discount) }}"
                                        required>
                                </div>

                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Settings</button>

                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection