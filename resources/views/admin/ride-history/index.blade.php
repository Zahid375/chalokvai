@extends('admin.layouts.main')

@section('title', 'Bookings')

@section('content')
    @can('booking.view')
    <div class="container-fluid" id="rideHistoryApp">
        <!-- Booking Management Header -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 mb-md-4">
            <div class="mb-3 mb-md-0">
                <h2 class="booking-heading mb-1">Bookings</h2>
                <div class="booking-subheading text-muted">Create, assign, and manage customer bookings</div>
            </div>
            @can('booking.create')
                <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary d-inline-flex align-items-center px-4 py-2"
                    style="border-radius:12px; font-weight:600;">
                    <i class="fas fa-plus mr-2"></i>
                    <span>New Booking</span>
                </a>
            @endcan
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4 stats-row">
            <!-- Pending - Orange -->
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="stat-card card-orange">
                    <div class="bg-shape stat-card-circle-1"></div>
                    <div class="bg-shape stat-card-circle-2"></div>
                    <div class="stat-card-body">
                        <div>
                            <div class="stat-label">Pending</div>
                            <div class="stat-value">{{ number_format($pendingCount ?? 0) }}</div>
                        </div>
                        <i class="fas fa-clock icon-right"></i>
                    </div>
                </div>
            </div>

            <!-- Accepted - Blue -->
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="stat-card card-blue">
                    <div class="bg-shape stat-card-circle-1"></div>
                    <div class="bg-shape stat-card-circle-2"></div>
                    <div class="stat-card-body">
                        <div>
                            <div class="stat-label">Accepted</div>
                            <div class="stat-value">{{ number_format($activeCount ?? 0) }}</div>
                        </div>
                        <i class="fas fa-check-circle icon-right"></i>
                    </div>
                </div>
            </div>

            <!-- Completed - Green -->
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="stat-card card-green">
                    <div class="bg-shape stat-card-circle-1"></div>
                    <div class="bg-shape stat-card-circle-2"></div>
                    <div class="stat-card-body">
                        <div>
                            <div class="stat-label">Completed</div>
                            <div class="stat-value">{{ number_format($completedCount ?? 0) }}</div>
                        </div>
                        <i class="fas fa-flag-checkered icon-right"></i>
                    </div>
                </div>
            </div>

            <!-- Total Booking - Purple -->
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="stat-card card-purple">
                    <div class="bg-shape stat-card-circle-1"></div>
                    <div class="bg-shape stat-card-circle-2"></div>
                    <div class="stat-card-body">
                        <div>
                            <div class="stat-label">Total Booking</div>
                            <div class="stat-value">{{ number_format($totalCount ?? 0) }}</div>
                        </div>
                        <i class="fas fa-list icon-right"></i>
                    </div>
                </div>
            </div>

            <!-- Available Drivers - Teal -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="stat-card card-teal">
                    <div class="bg-shape stat-card-circle-1"></div>
                    <div class="bg-shape stat-card-circle-2"></div>
                    <div class="stat-card-body">
                        <div>
                            <div class="stat-label">Available Drivers</div>
                            <div class="stat-value">{{ number_format($availableDrivers ?? 0) }}</div>
                        </div>
                        <i class="fas fa-car icon-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rides List in a Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body" style="padding:20px;">
                <div class="search-toolbar d-flex flex-column flex-md-row align-items-md-center gap-2" style="gap: .75rem;">
                    <div class="flex-grow-1">
                        <form id="serverSearchForm" method="GET" class="d-flex align-items-stretch">
                            <input id="rideSearch" name="q" value="{{ request('q', '') }}" type="text"
                                class="form-control ride-search-input me-3"
                                placeholder="Search by customer name, phone, or booking id">
                            <button type="submit" class="btn btn-secondary search-btn me-2" aria-label="Search">
                                <i class="fas fa-search me-2"></i>
                                <span>Search</span>
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary reset-btn ms-3"
                                aria-label="Reset filters">Reset</a>
                            @foreach (request()->except(['q', 'page']) as $key => $val)
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endforeach
                        </form>
                    </div>
                    <form id="serverPaymentForm" method="GET">
                        <select id="filterPayment" name="payment" class="form-select form-control" style="max-width:180px;"
                            onchange="this.form.submit()">
                            <option value="">All Payments</option>
                            <option value="pending" {{ request('payment') === 'pending' ? 'selected' : '' }}>Pending
                            </option>
                        </select>
                        @foreach (request()->except(['payment', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                    </form>
                    <form id="serverStatusForm" method="GET">
                        <select id="filterStatus" name="status" class="form-select form-control" style="max-width:180px;"
                            onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted
                            </option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed
                            </option>
                        </select>
                        @foreach (request()->except(['status', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                    </form>
                    <div id="rideResultsCount" class="text-muted small ms-md-auto" aria-live="polite"></div>
                </div>

                {{-- Top Pagination --}}
                @php
                    $isLengthAware = $rides instanceof \Illuminate\Pagination\LengthAwarePaginator;
                    $isCursor = $rides instanceof \Illuminate\Pagination\CursorPaginator;
                @endphp
                @if ($isLengthAware || $isCursor)
                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center px-3 pt-2 pb-1 gap-2">
                        <div class="d-flex align-items-center gap-3 per-page-control">
                            <label for="perPageTop" class="mb-0 text-muted small">Show per page</label>
                            <form id="perPageFormTop" method="GET">
                                <select id="perPageTop" name="per_page" class="form-select form-select-sm per-page-select"
                                    onchange="this.form.submit()">
                                    @php $pp = (int) request('per_page', 5); @endphp
                                    @foreach ([5, 10, 20, 50, 100] as $opt)
                                        <option value="{{ $opt }}" {{ $pp === $opt ? 'selected' : '' }}>
                                            {{ $opt }}</option>
                                    @endforeach
                                </select>
                                @foreach (request()->except(['per_page', 'page']) as $key => $val)
                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                @endforeach
                            </form>
                        </div>
                        <div class="text-muted small ms-md-auto">
                            @if ($isLengthAware)
                                Page {{ $rides->currentPage() }} of {{ $rides->lastPage() }}
                            @else
                                Showing {{ $rides->count() }} results
                            @endif
                        </div>
                        <div class="ms-md-3">
                            @if ($isLengthAware)
                                {{ $rides->withQueryString()->onEachSide(1)->links() }}
                            @else
                                {{ $rides->withQueryString()->links() }}
                            @endif
                        </div>
                    </div>
                    <hr class="my-2">
                @endif

                <div id="ridesList" class="d-flex flex-column">
                    @forelse(($rides ?? []) as $r)
                        @php
                            $pickup = optional($r->pickup_time)->format('Y-m-d H:i');
                            // Show completed_at as drop-off time when available
                            $drop = optional($r->completed_at ?? $r->arrival_date)->format('Y-m-d H:i');
                            // Actual time calculation:
                            // Prefer in_progress_at -> completed_at diff (most accurate). Format as "[Xd ]HH:MM:SS".
                            if (!empty($r->in_progress_at) && !empty($r->completed_at)) {
                                try {
                                    $start = \Carbon\Carbon::parse($r->in_progress_at);
                                    $end = \Carbon\Carbon::parse($r->completed_at);
                                    $secs = max(0, $end->getTimestamp() - $start->getTimestamp());
                                    $days = intdiv($secs, 86400);
                                    $secs -= $days * 86400;
                                    $hours = intdiv($secs, 3600);
                                    $secs -= $hours * 3600;
                                    $minutes = intdiv($secs, 60);
                                    $seconds = $secs - $minutes * 60;
                                    $timePart = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                                    $actualTime = ($days > 0 ? $days . 'd ' : '') . $timePart;
                                } catch (\Throwable $__) {
                                    $actualTime = 'Unknown';
                                }
                            } else {
                                // Fallback: picked_up_at -> completed_at
                                if (!empty($r->picked_up_at) && !empty($r->completed_at)) {
                                    try {
                                        $start = \Carbon\Carbon::parse($r->picked_up_at);
                                        $end = \Carbon\Carbon::parse($r->completed_at);
                                        $secs = max(0, $end->getTimestamp() - $start->getTimestamp());
                                        $days = intdiv($secs, 86400);
                                        $secs -= $days * 86400;
                                        $hours = intdiv($secs, 3600);
                                        $secs -= $hours * 3600;
                                        $minutes = intdiv($secs, 60);
                                        $seconds = $secs - $minutes * 60;
                                        $timePart = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                                        $actualTime = ($days > 0 ? $days . 'd ' : '') . $timePart;
                                    } catch (\Throwable $__) {
                                        $actualTime = 'Unknown';
                                    }
                                } else {
                                    // Older fallback: pickup_time -> arrival_date
                                    if ($r->pickup_time && $r->arrival_date) {
                                        try {
                                            $start = \Carbon\Carbon::parse($r->pickup_time);
                                            $end = \Carbon\Carbon::parse($r->arrival_date);
                                            $secs = max(0, $end->getTimestamp() - $start->getTimestamp());
                                            $days = intdiv($secs, 86400);
                                            $secs -= $days * 86400;
                                            $hours = intdiv($secs, 3600);
                                            $secs -= $hours * 3600;
                                            $minutes = intdiv($secs, 60);
                                            $seconds = $secs - $minutes * 60;
                                            $timePart = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                                            $actualTime = ($days > 0 ? $days . 'd ' : '') . $timePart;
                                        } catch (\Throwable $__) {
                                            $actualTime = 'Unknown';
                                        }
                                    } elseif ($r->pickup_time && !$r->arrival_date) {
                                        $actualTime = 'Not complete yet';
                                    } else {
                                        $actualTime = 'Not started yet';
                                    }
                                }
                            }

                            // Duration display based on service_type (use inclusive day count for outstation)
                            $durationDisplay = '-';
                            $serviceType = strtolower(trim($r->service_type ?? ''));
                            if ($serviceType === 'hourly') {
                                $hrs = (int) ($r->hours ?? 0);
                                if ($hrs > 0) {
                                    $durationDisplay = $hrs . ' hour' . ($hrs > 1 ? 's' : '');
                                }
                            } elseif ($serviceType === 'daily') {
                                $d = (int) ($r->daily_hours ?? 0);
                                if ($d > 0) {
                                    $durationDisplay = $d . ' day' . ($d > 1 ? 's' : '');
                                }
                            } elseif ($serviceType === 'outstation') {
                                if (!empty($r->departure_date) && !empty($r->arrival_date)) {
                                    try {
                                        $dep = \Carbon\Carbon::parse($r->departure_date);
                                        $arr = \Carbon\Carbon::parse($r->arrival_date);
                                        // Inclusive day count: same-day booking => 1 day
                                        $days = max(1, $dep->diffInDays($arr) + 1);
                                        $durationDisplay = $days . ' day' . ($days > 1 ? 's' : '');
                                    } catch (\Throwable $__) {
                                        $durationDisplay = '-';
                                    }
                                }
                            }
                            $statusRaw = strtolower($r->booking_status ?? 'unknown');
                            // Use if/elseif instead of PHP 8 'match' to avoid syntax issues on older runtimes
                            $statusClass = 'status-pill--default';
                            if ($statusRaw === 'pending') {
                                $statusClass = 'status-pill--pending';
                            } elseif ($statusRaw === 'accepted') {
                                $statusClass = 'status-pill--accepted';
                            } elseif ($statusRaw === 'confirmed') {
                                $statusClass = 'status-pill--confirmed';
                            } elseif ($statusRaw === 'active') {
                                $statusClass = 'status-pill--active';
                            } elseif ($statusRaw === 'completed') {
                                $statusClass = 'status-pill--completed';
                            } elseif ($statusRaw === 'cancelled') {
                                $statusClass = 'status-pill--cancelled';
                            }

                            $id = $r->id;
                            $padded3 = sprintf('%03d', $id);
                            $createdPretty = optional($r->created_at)->format('Y-m-d H:i');
                            $dataSearch = trim(
                                "id: bk{$padded3} {$id} bk{$id} bk {$padded3} bk{$padded3} " .
                                    strtolower($r->customer_name_user ?? ($r->customer_name ?? '')) .
                                    ' ' .
                                    ($r->customer_phone ?? '') .
                                    ' ' .
                                    $statusRaw .
                                    ' ' .
                                    strtolower($r->payment_status ?? '') .
                                    ' ' .
                                    ($createdPretty ?? '') .
                                    ' ' .
                                    ($pickup ?? '') .
                                    ' ' .
                                    ($drop ?? ''),
                            );
                        @endphp
                        <div class="ride-row d-flex flex-column flex-md-row align-items-start {{ $statusRaw === 'cancelled' ? 'ride-row--cancelled' : '' }}"
                            data-status="{{ $statusRaw }}" data-payment="{{ strtolower($r->payment_status ?? '') }}"
                            data-search="{{ $dataSearch }}">
                            {{-- Top-right badge group: meta badges (service/trip) + status --}}
                            <div class="row-badge-group no-row-nav">
                                @php
                                    $svc = strtolower(trim($r->service_type ?? ''));
                                    $tpe = strtolower(trim($r->trip_type ?? ''));
                                @endphp
                                <div class="row-meta-badges">
                                    <span class="badge meta-badge svc-badge {{ $svc === 'hourly' ? 'bg-primary' : ($svc === 'daily' ? 'bg-info' : ($svc === 'outstation' ? 'bg-warning' : 'bg-secondary')) }} text-white">
                                        {{ ucfirst($r->service_type ?? '-') }}
                                    </span>
                                    <span class="badge meta-badge trip-badge {{ $tpe === 'one-way' ? 'bg-success' : ($tpe === 'round-trip' ? 'bg-dark' : 'bg-secondary') }} text-white">
                                        {{ ucfirst(str_replace('-', ' ', $r->trip_type ?? '-')) }}
                                    </span>
                                </div>
                                <span class="status-pill-inline row-status-pill {{ $statusClass }}">{{ $statusRaw }}</span>
                            </div>
                            {{-- Top-right action buttons (stacked under badge). Hidden on small screens where table actions remain. --}}
                            <div class="row-top-actions no-row-nav">
                                {{-- Assign only when pending --}}
                                @if ($statusRaw === 'pending')
                                    @can('booking.assign_driver')
                                    <button type="button" class="btn btn-sm btn-outline-primary assign-btn" data-booking-id="{{ $r->id }}" data-current-driver-id="{{ $r->driver_id ?? '' }}">
                                        <i class="fas fa-user-check btn-icon" style="margin-right:6px;"></i> Assign Driver
                                    </button>
                                    @endcan
                                @endif
                                {{-- Cancel when pending or accepted --}}
                                @if (in_array($statusRaw, ['pending','accepted']))
                                    @can('booking.cancel')
                                    <button type="button" class="btn btn-sm btn-outline-danger cancel-btn" data-booking-id="{{ $r->id }}">
                                        <i class="fas fa-times btn-icon" style="margin-right:6px;"></i> Cancel
                                    </button>
                                    @endcan
                                @endif
                            </div>
                            <!-- Column 1: ID, Name + Status, Phone, Booking Time -->
                            <div class="ride-col col-md-4">
                                <div class="id-status d-flex align-items-center mb-1">
                                    <div class="booking-id text-muted">ID: BK{{ sprintf('%03d', $r->id) }}</div>
                                </div>
                                <div class="customer-name fw-bold mb-1">{{ $r->customer_name_user ?? $r->customer_name }}
                                </div>
                                <div class="customer-phone mb-1"><i
                                        class="fas fa-phone"></i><span>{{ $r->customer_phone }}</span></div>
                                <div class="booking-time-label text-muted small">Booking Time</div>
                                <div class="booking-time fw-semibold">{{ optional($r->created_at)->format('Y-m-d H:i') }}
                                </div>
                                <div class="label text-muted small mt-2">Pickup location</div>
                                <div class="value fw-semibold">{{ $r->pickup_location ?? '-' }}</div>
                            </div>
                            <!-- Column 2: Pickup/Dropoff Times -->
                            <div class="ride-col col-md-3 mt-3 mt-md-0">
                                <div class="label text-muted small">Pickup Time</div>
                                <div class="value fw-semibold">{{ $pickup ?? '-' }}</div>
                                <div class="label text-muted small mt-3">Drop-off Time</div>
                                <div class="value fw-semibold">{{ $drop ?? '-' }}</div>
                                @if (!empty($r->destination))
                                    <div class="label text-muted small mt-2">Destination</div>
                                    <div class="value fw-semibold">{{ $r->destination }}</div>
                                @endif
                            </div>
                            <!-- Column 3: Duration/Actual Time -->
                            <div class="ride-col col-md-3 mt-3 mt-md-0">
                                <div class="label text-muted small">Duration</div>
                                <div class="value fw-semibold">{{ $durationDisplay }}</div>
                                <div class="label text-muted small mt-3">Actual Time</div>
                                <div class="value fw-semibold">{{ $actualTime }}</div>
                            </div>
                            <!-- Column 4: Actions (Assign + Cancel) -->
                            <div
                                class="ride-col col-md-2 mt-3 mt-md-0 d-flex flex-column align-items-stretch justify-content-md-center">
                                {{-- Actions column: show assign only for pending, cancel for pending/accepted --}}
                                @if ($statusRaw === 'pending')
                                    @can('booking.assign_driver')
                                    <button type="button" class="btn btn-outline-primary assign-btn mb-2"
                                        data-booking-id="{{ $r->id }}"
                                        data-current-driver-id="{{ $r->driver_id ?? '' }}">
                                        <i class="fas fa-user-check btn-icon"></i>
                                        @if (!empty($r->driver_id))
                                            Reassign
                                        @else
                                            Assign Driver
                                        @endif
                                    </button>
                                    @endcan
                                @endif
                                @if (in_array($statusRaw, ['pending','accepted']))
                                    @can('booking.cancel')
                                    <button type="button" class="btn btn-outline-danger cancel-btn mx-auto"><i
                                            class="fas fa-times btn-icon"></i>Cancel</button>
                                    @endcan
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">No rides found.</div>
                    @endforelse
                </div>
                <div id="noResults" role="status" aria-live="polite" class="text-center text-muted py-5 d-none">No
                    results
                    match your search and filters.</div>

                {{-- Bottom Pagination --}}
                @php
                    $isLengthAware = $rides instanceof \Illuminate\Pagination\LengthAwarePaginator;
                    $isCursor = $rides instanceof \Illuminate\Pagination\CursorPaginator;
                @endphp
                @if ($isLengthAware || $isCursor)
                    <hr class="my-2">
                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center px-3 pt-1 gap-2">
                        <div class="d-flex align-items-center gap-3 order-2 order-md-1 per-page-control">
                            <label for="perPageBottom" class="mb-0 text-muted small">Show per page</label>
                            <form id="perPageFormBottom" method="GET">
                                <select id="perPageBottom" name="per_page"
                                    class="form-select form-select-sm per-page-select" onchange="this.form.submit()">
                                    @php $pp = (int) request('per_page', 5); @endphp
                                    @foreach ([5, 10, 20, 50, 100] as $opt)
                                        <option value="{{ $opt }}" {{ $pp === $opt ? 'selected' : '' }}>
                                            {{ $opt }}</option>
                                    @endforeach
                                </select>
                                @foreach (request()->except(['per_page', 'page']) as $key => $val)
                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                @endforeach
                            </form>
                        </div>
                        <div class="text-muted small order-1 order-md-2">
                            @if ($isLengthAware)
                                Showing {{ $rides->firstItem() }} to {{ $rides->lastItem() }} of {{ $rides->total() }}
                                results
                            @else
                                Showing {{ $rides->count() }} results
                            @endif
                        </div>
                        <div class="ms-3 order-3">
                            @if ($isLengthAware)
                                {{ $rides->withQueryString()->onEachSide(1)->links() }}
                            @else
                                {{ $rides->withQueryString()->links() }}
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Assign Driver Modal (moved into content so it's in DOM before scripts run) -->
    <div class="modal fade" id="assignDriverModal" tabindex="-1" aria-labelledby="assignModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px;">
                <div class="modal-header" style="border:none;">
                    <div>
                        <h5 class="modal-title fw-bold" id="assignModalTitle">Assign Driver to Booking</h5>
                        <div id="assignModalMeta" class="text-muted small mt-1"></div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="assignDriverForm" method="POST" action="#">
                        @csrf
                        <div class="form-group">
                            <label for="assignDriverSelect" class="fw-semibold">Select Driver</label>
                            <select id="assignDriverSelect" name="driver_id" class="form-control" required>
                                <option value="" selected>Choose a driver</option>
                                @foreach ($driversList ?? [] as $d)
                                    <option value="{{ $d['id'] }}">
                                        {{ $d['name'] }}
                                        @if ($d['status'] === 'Busy')
                                            (Busy)
                                        @else
                                            (Available)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted mt-2" style="font-size: .9rem;">
                                Busy drivers will receive a notification about this booking request
                            </div>
                        </div>
                        <div class="mt-4">
                            <button id="assignSubmitBtn" type="submit" class="btn btn-primary w-100"
                                style="border-radius:12px; font-weight:700;">
                                Assign Driver
                            </button>
                        </div>
                    </form>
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
    <style>
        /* Layout five stat cards in one row on large screens */
        @media (min-width: 992px) {
            #rideHistoryApp .stats-row {
                display: flex;
                gap: 1rem;
            }

            /* Make each column take 20% width (5 columns) and preserve inner padding/margins */
            #rideHistoryApp .stats-row>div {
                flex: 0 0 calc(20% - 0.8rem);
                max-width: calc(20% - 0.8rem);
            }
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            color: white;
            position: relative;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            padding: 0; /* Reset padding from previous generic style */
            background: none; /* Reset bg */
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .stat-card-body {
            padding: 15px;
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stat-card .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            z-index: 1;
        }
        
        /* Gradients */
        .card-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
        .card-green { background: linear-gradient(135deg, #4ade80 0%, #16a34a 100%); }
        .card-orange { background: linear-gradient(135deg, #facc15 0%, #ca8a04 100%); }
        .card-purple { background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%); }
        .card-teal { background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%); } /* Tailwind teal-500 to teal-600 */

        .stat-card .icon-right {
            opacity: 0.8;
            font-size: 1.5rem;
            color: white; /* Ensure icons are white */
        }

        /* Decorative Circles */
        .stat-card-circle-1 {width: 100px; height: 100px; bottom: -30px; right: -30px;}
        .stat-card-circle-2 {width: 60px; height: 60px; bottom: 40px; right: 40px;}
        
        .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            opacity: 0.95;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
            color: white; /* Ensure text is white */
        }
        .stat-value {
            font-size: 1.4rem;
            font-weight: 700;
            line-height: 1.2;
            color: white; /* Ensure text is white */
        }

        .booking-heading {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .booking-subheading {
            font-size: 1.05rem;
        }

        .btn-gradient {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            color: #fff !important;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(37, 117, 252, 0.25);
        }

        .btn-gradient:hover {
            opacity: 0.95;
            color: #fff;
        }

        .btn-gradient i {
            margin-right: .5rem;
        }



        /* Search input and button spacing */
        .ride-search-input {
            padding-left: 0.75rem;
        }

        .search-btn {
            border-radius: 8px;
            padding: 0.45rem 0.9rem;
            display: inline-flex;
            align-items: center;
        }

        .reset-btn {
            border-radius: 8px;
            padding: 0.45rem 0.9rem;
            height: 38px;
        }

        /* Elevate the main card for better visibility with a subtle all-sides ring */
        #rideHistoryApp .card.shadow-sm {
            box-shadow:
                0 10px 24px rgba(0, 0, 0, 0.10),
                0 0 0 1px rgba(0, 0, 0, 0.04) !important;
            /* tiny ring on all sides */
            border-radius: 16px;
        }

        /* Match search placeholder and filters text size to label size (0.875rem) */
        #rideHistoryApp .search-toolbar .form-control,
        #rideHistoryApp .search-toolbar .form-select {
            font-size: 0.875rem;
        }

        #rideHistoryApp .search-toolbar .ride-search-input::placeholder {
            font-size: 0.875rem;
        }

        /* Make search box match page control design */
        #rideHistoryApp .search-toolbar .ride-search-input {
            border-radius: 8px;
            border: 1px solid #e6e9ef;
            padding: 0.45rem 0.75rem;
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.02);
            height: 38px;
        }

        #rideHistoryApp .search-toolbar .ride-search-input:focus {
            border-color: #b6d4fe;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15);
            outline: none;
        }

        /* Match button height to input */
        #rideHistoryApp .search-toolbar .search-btn {
            height: 38px;
        }

        #rideHistoryApp .search-toolbar .reset-btn {
            height: 38px;
        }

        /* Extra gap between input and buttons when needed */
        #rideHistoryApp #serverSearchForm .ride-search-input {
            margin-right: 1rem !important;
        }

        /* Ensure gap between Search and Reset buttons */
        #rideHistoryApp #serverSearchForm .search-btn {
            margin-right: .75rem !important;
        }

        /* Ride rows inside card */
        #ridesList {
            width: 100%;
        }

        /* Give search + filters the same outside gap as ride rows */
        .search-toolbar {
            margin: 10px 12px;
        }

        /* Per-page control styling to match design */
        .per-page-control label {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .per-page-select {
            min-width: 84px;
            font-size: 0.875rem;
            padding: 0.25rem 1.75rem 0.25rem 0.5rem;
            /* compact height */
            border-radius: 8px;
        }

        /* Extra gap between label and dropdown */
        .per-page-control {
            gap: 0.75rem !important;
            /* ensure visible space between text and select */
        }

        .ride-row {
            padding: 18px 20px;
            border: 1px solid #e6e9ef;
            border-radius: 16px;
            background: #fff;
            position: relative;
            box-shadow:
                0 4px 14px rgba(0, 0, 0, 0.10),
                0 1px 0 rgba(0, 0, 0, 0.02),
                0 0 0 1px rgba(0, 0, 0, 0.04);
            /* subtle all-sides ring */
            margin: 10px 12px;
            transition: box-shadow 0.2s ease, transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
            will-change: transform, box-shadow;
        }

        .ride-row:hover {
            box-shadow:
                0 10px 28px rgba(0, 0, 0, 0.12),
                0 2px 0 rgba(0, 0, 0, 0.02),
                0 0 0 1px rgba(0, 0, 0, 0.05);
            background-color: #f7fbff;
            /* very light blue tint for subtle hover */
            border-color: #e6f0fa;
            /* tiny border tint to match hover bg */
            transform: translateY(-1px);
        }

        /* Cancelled row subtle red background */
        .ride-row--cancelled {
            background-color: #fff5f5;
            border-color: #f5c2c7;
        }
        .ride-row--cancelled:hover {
            background-color: #fff0f0;
            border-color: #f3baba;
            transform: none;
        }

        /* Force-hide rows regardless of Bootstrap display utilities order */
        .ride-row.is-hidden {
            display: none !important;
        }

        .ride-col {
            color: #000;
        }

        .customer-name {
            font-size: 1.05rem;
            color: #000;
            font-weight: 700;
        }

        .status-pill-inline {
            background: #e3f5fe;
            color: #14719a;
            font-size: .7rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 16px;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .status-pill--pending {
            background: #fff3cd;
            color: #7a5a00;
        }

        .status-pill--confirmed,
        .status-pill--active,
        .status-pill--accepted {
            background: #e3f5fe;
            color: #14719a;
        }

        .status-pill--completed {
            background: #d1f4e2;
            color: #157347;
        }

        .status-pill--cancelled {
            background: #fde2e1;
            color: #b02a37;
        }
        /* Position the status pill in top-right corner of the ride row */
        /* Badge group in top-right: meta badges + status badge in single row, consistent sizing */
        .row-badge-group {
            position: absolute;
            top: 8px;
            right: 12px;
            z-index: 6;
            display: flex;
            gap: 0.35rem;
            align-items: center;
        }
        .row-badge-group .meta-badge,
        .row-badge-group .row-status-pill {
            /* enforce identical box sizing and height */
            box-sizing: border-box;
            height: 28px;
            padding: 0 0.6rem;
            font-size: 0.72rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            line-height: 1;
            min-width: 64px;
        }
        /* Slightly narrower for very short meta badges but keep same height */
        .row-badge-group .meta-badge {
            min-width: 56px;
            padding: 0 0.45rem;
        }
        .row-top-actions {
            position: absolute;
            top: 44px;
            right: 12px;
            z-index: 6;
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end;
        }
        .row-top-actions .btn-sm { padding: 0.45rem 1rem; min-width: 110px; white-space: nowrap; border-radius: 10px; font-weight: 600; font-size: 0.8rem; }
        /* Hide original action buttons on larger screens since top-right actions are shown */
        @media (min-width: 768px) {
            .ride-col.col-md-2 .assign-btn,
            .ride-col.col-md-2 .cancel-btn {
                display: none !important;
            }
        }

        .customer-phone {
            color: #000;
        }

        .customer-phone i {
            margin-right: 6px;
            font-size: 0.9em;
            /* make the mobile/phone icon a little smaller */
            line-height: 1;
            vertical-align: -0.05em;
        }

        .label {
            font-size: 0.875rem;
        }

        .value {
            font-size: 0.95rem;
            color: #000;
        }

        .booking-time {
            color: #000;
            font-size: 0.875rem;
        }

        /* Booking ID same size as labels, and gap to the status */
        .booking-id {
            font-size: 0.875rem;
        }

        .id-status .status-pill-inline {
            margin-left: 10px;
        }

        .cancel-btn {
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 0.45rem 0.85rem;
            line-height: 1.2;
            white-space: nowrap;
        }

        /* Ensure proper, scalable spacing between the X icon and text inside the cancel button */
        .cancel-btn .btn-icon {
            margin-right: 0.8em;
            /* scales with the reduced button size */
            line-height: 1;
            vertical-align: -0.05em;
        }

        /* Assign button styled similarly to cancel but in primary (sidebar) color */
        .assign-btn {
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 0.45rem 0.85rem;
            line-height: 1.2;
            white-space: nowrap;
            color: #4e73df;
            /* SB Admin primary */
            border-color: #4e73df;
            background-color: transparent;
        }

        .assign-btn:hover,
        .assign-btn:focus {
            color: #224abe;
            /* darker primary from gradient */
            border-color: #224abe;
            background-color: rgba(78, 115, 223, 0.06);
        }

        .assign-btn .btn-icon {
            margin-right: 0.6em;
        }

        @media (max-width: 767.98px) {
            .ride-row {
                padding: 16px;
                margin: 10px;
            }

            .ride-col {
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function() {
            const searchInput = document.getElementById('rideSearch');
            const searchForm = document.getElementById('serverSearchForm');
            if (searchInput && searchForm) {
                // Submit on Enter (let the form submit normally)
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        // Allow default form submit
                    }
                });
            }

            // Assign button: open modal and populate (query elements at click time)
            document.querySelectorAll('.assign-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const assignModal = document.getElementById('assignDriverModal');
                    const assignForm = document.getElementById('assignDriverForm');
                    const assignTitle = document.getElementById('assignModalTitle');
                    const assignMeta = document.getElementById('assignModalMeta');
                    const assignSubmitBtn = document.getElementById('assignSubmitBtn');
                    const driverSelect = document.getElementById('assignDriverSelect');
                    const bookingId = this.getAttribute('data-booking-id');
                    const currentDriverId = this.getAttribute('data-current-driver-id');
                    const row = this.closest('.ride-row');
                    const bookingLabel = row?.querySelector('.booking-id')?.textContent?.trim() ||
                        `ID: BK${String(bookingId).padStart(3,'0')}`;
                    const customerName = row?.querySelector('.customer-name')?.textContent?.trim() ||
                        '';
                    const isReassign = currentDriverId && currentDriverId !== '';
                    assignTitle.textContent = isReassign ? 'Reassign Driver to Booking' :
                        'Assign Driver to Booking';
                    assignMeta.textContent = `${bookingLabel} - ${customerName}`;

                    // target action to booking-specific route
                    assignForm.action = `{{ url('admin/ride-history') }}/${bookingId}/assign`;

                    // reset selection
                    if (driverSelect) {
                        if (isReassign) {
                            driverSelect.value = currentDriverId;
                        } else {
                            driverSelect.selectedIndex = 0;
                        }
                    }

                    // update submit button text
                    if (assignSubmitBtn) {
                        assignSubmitBtn.textContent = isReassign ? 'Update Assignment' :
                            'Assign Driver';
                    }

                    // show modal
                    // Uses Bootstrap modal JS from sb-admin
                    if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                        $(assignModal).modal('show');
                    } else if (assignModal && assignModal.classList) {
                        // Fallback: manually toggle display if bootstrap plugin is unavailable
                        assignModal.classList.add('show');
                        assignModal.style.display = 'block';
                        assignModal.removeAttribute('aria-hidden');
                    }
                });
            });
        })();
    </script>
@endpush
