@extends('admin.layouts.main')
@section('title', 'Dashboard')
@section('content')
    @can('menu.dashboard')
        <div class="container-fluid bg-light"
            style="min-height: calc(100vh - 80px); padding-top:0.5rem; padding-bottom:1.25rem;">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between pb-2">
                <div class="mb-3 mb-md-0">
                    <h1 class="h3 mb-0 text-gray-900 font-weight-bold" style="font-size:1.1rem;">Dashboard</h1>
                    <div class="text-muted small mt-1" style="font-size:0.8rem;">Welcome back — here's your driver-hire
                        overview.</div>
                </div>
                <div class="d-flex">
                    @can('booking.create')
                        <a href="{{ route('admin.bookings.create') }}"
                            class="btn btn-primary d-flex align-items-center shadow-sm mr-2"
                            style="border-radius:8px; padding: 0.35rem 0.7rem; font-weight: 600; font-size:0.85rem;">
                            <i class="fas fa-plus-circle mr-2"></i> Create Booking
                        </a>
                    @endcan
                    @can('driver.create')
                        <a href="{{ route('admin.drivers.create') }}" class="btn btn-dark d-flex align-items-center shadow-sm"
                            style="border-radius:8px; padding: 0.35rem 0.7rem; font-weight: 600; font-size:0.85rem;">
                            <i class="fas fa-user-plus mr-2"></i> Create Driver
                        </a>
                    @endcan
                </div>
            </div>
            @push('styles')
                <style>
                    .stat-card {
                        border: none;
                        border-radius: 12px;
                        color: white;
                        position: relative;
                        overflow: hidden;
                        height: 100%;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                        transition: transform 0.2s, box-shadow 0.2s;
                    }

                    .stat-card:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                    }

                    .stat-card-body {
                        padding: 12px 15px;
                        /* Reduced padding */
                        position: relative;
                        z-index: 2;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        height: 80px;
                        /* Fixed smaller height */
                    }

                    .stat-card .bg-shape {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.12);
                        z-index: 1;
                    }

                    /* ... gradients skipped logic remains same if not editing ... */
                    /* Re-declaring gradients to be safe as chunks are replaced */
                    .card-blue {
                        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                    }

                    .card-green {
                        background: linear-gradient(135deg, #4ade80 0%, #16a34a 100%);
                    }

                    .card-orange {
                        background: linear-gradient(135deg, #facc15 0%, #ca8a04 100%);
                    }

                    .card-purple {
                        background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
                    }

                    .stat-card .icon-right {
                        opacity: 0.7;
                        font-size: 1.25rem;
                        /* Reduced icon size */
                    }

                    /* Decorative Circles - Reduced size */
                    .stat-card-circle-1 {
                        width: 70px;
                        height: 70px;
                        bottom: -20px;
                        right: -20px;
                    }

                    .stat-card-circle-2 {
                        width: 40px;
                        height: 40px;
                        bottom: 30px;
                        right: 30px;
                    }

                    .stat-label {
                        font-size: 0.7rem;
                        /* Reduced label size */
                        font-weight: 600;
                        opacity: 0.9;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                        margin-bottom: 0px;
                    }

                    .stat-value {
                        font-size: 1.2rem;
                        /* Reduced value size */
                        font-weight: 700;
                        line-height: 1.1;
                    }

                    /* Chart Containers */
                    .chart-card {
                        background: #fff;
                        border-radius: 12px;
                        padding: 15px;
                        /* Reduced from 20px */
                        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
                        height: 100%;
                    }

                    .chart-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 10px;
                        /* Reduced from 20px */
                    }

                    .chart-title {
                        font-size: 0.95rem;
                        /* Reduced from 1.1rem */
                        font-weight: 700;
                        color: #4a5568;
                    }
                </style>
                <!-- Flatpickr -->
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
                <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css">
            @endpush

            <div class="row mt-4">
                <!-- Total Bookings - Blue -->
                <div class="col-md-3 col-12 mb-4">
                    <div class="stat-card card-blue">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div>
                                <div class="stat-label">Total Bookings</div>
                                <div class="stat-value">{{ $totalBookings }}</div>
                            </div>
                            <i class="fas fa-calendar-alt icon-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Customers - Green -->
                <div class="col-md-3 col-12 mb-4">
                    <div class="stat-card card-green">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div>
                                <div class="stat-label">Total Customers</div>
                                <div class="stat-value">{{ $totalCustomers }}</div>
                            </div>
                            <i class="fas fa-user icon-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Active Drivers - Orange -->
                <div class="col-md-3 col-12 mb-4">
                    <div class="stat-card card-orange">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div>
                                <div class="stat-label">Active Drivers</div>
                                <div class="stat-value">{{ $totalDrivers }}</div>
                            </div>
                            <i class="fas fa-user-cog icon-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Avg. Rating - Purple -->
                <div class="col-md-3 col-12 mb-4">
                    <div class="stat-card card-purple">
                        <div class="bg-shape stat-card-circle-1"></div>
                        <div class="bg-shape stat-card-circle-2"></div>
                        <div class="stat-card-body">
                            <div>
                                <div class="stat-label">Avg. Rating</div>
                                <div class="stat-value">{{ $avgRating }}</div>
                            </div>
                            <i class="far fa-star icon-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row mb-4">

                <!-- Line Chart -->
                <div class="col-lg-7 col-12 mb-3">
                    <div class="chart-card">
                        <div class="chart-header py-2">
                            <h5 class="chart-title mb-0">Booking Trends</h5>
                            <div class="d-flex align-items-center">
                                <input type="text" id="lineDateRange" class="form-control form-control-sm mr-2 d-none"
                                    placeholder="Range" style="width: 140px; font-size:0.75rem;">
                                <select id="lineFilter" class="form-control form-control-sm"
                                    style="width: 90px; font-weight: 600; font-size:0.75rem; border-radius:6px; background-color:#f8f9fc; border:none; color:#4a5568;">
                                    <option value="today">Today</option>
                                    <option value="week">Weekly</option>
                                    <option value="month">Monthly</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                        </div>
                        <div id="bookingLineChart"></div>
                    </div>
                </div>

                <!-- Pie Chart -->
                <div class="col-lg-5 col-12 mb-3">
                    <div class="chart-card">
                        <div class="chart-header py-2">
                            <h5 class="chart-title mb-0">Platform Earnings</h5>
                            <div class="d-flex align-items-center">
                                <input type="text" id="pieDateRange" class="form-control form-control-sm mr-2 d-none"
                                    placeholder="Range" style="width: 140px; font-size:0.75rem;">
                                <select id="pieFilter" class="form-control form-control-sm"
                                    style="width: 90px; font-weight: 600; font-size:0.75rem; border-radius:6px; background-color:#f8f9fc; border:none; color:#4a5568;">
                                    <option value="today">Today</option>
                                    <option value="week">Weekly</option>
                                    <option value="month">Monthly</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                        </div>
                        <div id="earningPieChart"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings List -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-4" style="border-radius: 12px; border: none;">
                        <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between"
                            style="border-top-left-radius: 12px; border-top-right-radius: 12px; border-bottom: 1px solid #f1f5f9;">
                            <h6 class="m-0 font-weight-bold text-gray-800" style="font-size: 1rem;">Recent Bookings</h6>
                            <a href="{{ route('admin.ride-history.index') }}" class="text-primary small font-weight-bold"
                                style="text-decoration: none;">See More <i class="fas fa-chevron-right ml-1"
                                    style="font-size: 0.7rem;"></i></a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle" id="recentBookingsTable" width="100%"
                                    cellspacing="0">
                                    <thead style="background-color: #f8f9fc;">
                                        <tr>
                                            <th style="width: 40px;">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="checkAll">
                                                    <label class="custom-control-label" for="checkAll"></label>
                                                </div>
                                            </th>
                                            <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Customer
                                                <i class="fas fa-sort float-right text-gray-300"></i>
                                            </th>
                                            <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Trip Info
                                                <i class="fas fa-sort float-right text-gray-300"></i>
                                            </th>
                                            <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Price
                                                <i class="fas fa-sort float-right text-gray-300"></i>
                                            </th>
                                            <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Driver
                                                <i class="fas fa-sort float-right text-gray-300"></i>
                                            </th>
                                            <th class="border-0 font-weight-bold text-gray-600 small text-uppercase">Status
                                                <i class="fas fa-sort float-right text-gray-300"></i>
                                            </th>
                                            <th class="border-0" style="width: 50px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentBookings as $booking)
                                            <tr class="booking-row">
                                                <td class="align-middle">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="check_{{ $booking->id }}">
                                                        <label class="custom-control-label" for="check_{{ $booking->id }}"></label>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $booking->customer?->profile_picture ? asset('storage/' . $booking->customer->profile_picture) : asset('assets/admin/img/undraw_profile.svg') }}"
                                                            class="rounded-circle mr-3" width="35" height="35"
                                                            style="object-fit: cover; border: 1px solid #e3e6f0;">
                                                        <div>
                                                            <div class="font-weight-bold text-dark">
                                                                {{ $booking->customer?->name ?? 'Unknown' }}
                                                            </div>
                                                            <div class="small text-muted">{{ $booking->customer?->phone ?? '' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="mb-1">
                                                        @if($booking->trip_type)
                                                            <span
                                                                class="badge badge-soft-primary border border-primary text-primary mr-1">{{ ucfirst(str_replace('_', ' ', $booking->trip_type)) }}</span>
                                                        @endif
                                                        @if($booking->service_type)
                                                            <span
                                                                class="badge badge-soft-info border border-info text-info">{{ ucfirst(str_replace('_', ' ', $booking->service_type)) }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="small text-truncate" style="max-width: 200px;">
                                                        <i class="fas fa-map-marker-alt text-danger mr-1 icon-xs"></i>
                                                        {{ \Illuminate\Support\Str::limit($booking->pickup_location, 25) }}
                                                    </div>
                                                </td>
                                                <td class="align-middle font-weight-bold text-dark">
                                                    {{ number_format($booking->estimated_fare, 2) }}
                                                    <span
                                                        class="small text-muted font-weight-normal">{{ $booking->currency ?? 'BDT' }}</span>
                                                </td>
                                                <td class="align-middle">
                                                    @if($booking->driver)
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ $booking->driver->profile_picture ? asset('storage/' . $booking->driver->profile_picture) : asset('assets/admin/img/undraw_profile.svg') }}"
                                                                class="rounded-circle mr-2" width="25" height="25"
                                                                style="object-fit: cover;">
                                                            <span class="small">{{ $booking->driver->name }}</span>
                                                        </div>
                                                    @else
                                                        <span class="badge badge-secondary font-weight-normal">Unassigned</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle">
                                                    @php
                                                        $statusMap = [
                                                            'pending' => ['color' => 'warning', 'label' => 'Pending'],
                                                            'completed' => ['color' => 'success', 'label' => 'Completed'],
                                                            'cancelled' => ['color' => 'danger', 'label' => 'Cancelled'],
                                                            'accepted' => ['color' => 'primary', 'label' => 'Accepted'],
                                                            'arrived' => ['color' => 'info', 'label' => 'Arrived'],
                                                            'on_trip' => ['color' => 'primary', 'label' => 'On Trip'],
                                                        ];
                                                        $statusInfo = $statusMap[$booking->booking_status] ?? ['color' => 'secondary', 'label' => $booking->booking_status];
                                                    @endphp
                                                    <span
                                                        class="badge badge-soft-{{ $statusInfo['color'] }} text-{{ $statusInfo['color'] }} border border-{{ $statusInfo['color'] }} px-2 py-1"
                                                        style="border-radius: 6px;">
                                                        @if($booking->booking_status == 'completed' || $booking->booking_status == 'accepted')
                                                            <i class="fas fa-check-circle mr-1"></i>
                                                        @elseif($booking->booking_status == 'cancelled')
                                                            <i class="fas fa-times-circle mr-1"></i>
                                                        @elseif($booking->booking_status == 'pending')
                                                            <i class="fas fa-clock mr-1"></i>
                                                        @endif
                                                        {{ $statusInfo['label'] }}
                                                    </span>
                                                </td>
                                                <td class="align-middle text-right">
                                                    <div class="dropdown no-arrow">
                                                        <a class="dropdown-toggle btn btn-sm btn-link text-gray-400" href="#"
                                                            role="button" id="dropdownMenuLink{{$booking->id}}"
                                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                                            aria-labelledby="dropdownMenuLink{{$booking->id}}">
                                                            <a class="dropdown-item" href="#">View Details</a>
                                                            <a class="dropdown-item" href="#">Edit</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5 text-muted">No bookings found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end p-3">
                                {{ $recentBookings->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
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

                .gap-3 {
                    gap: 0.6rem;
                }

                .booking-row {
                    transition: all 0.2s;
                }

                .booking-row:hover {
                    background-color: #f8fafe;
                }

                .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
                    background-color: #4e73df;
                    border-color: #4e73df;
                }
            </style>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const checkAll = document.getElementById('checkAll');
                    if (checkAll) {
                        checkAll.addEventListener('change', function () {
                            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
                            checkboxes.forEach(cb => cb.checked = this.checked);
                        });
                    }
                });
            </script>
        </div>
    @else
        <div class="container-fluid">
            <div class="alert alert-danger mt-4">You do not have permission to view this page.</div>
        </div>
    @endcan
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- Configuration ---
            const optionsLine = {
                series: [],
                chart: { type: 'area', height: 220, fontFamily: 'Nunito, sans-serif', toolbar: { show: false } },
                colors: ['#3b82f6', '#10b981', '#f59e0b'], // Blue (All), Green (Completed), Orange (Pending)
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                xaxis: { categories: [] },
                tooltip: { theme: 'light' },
                fill: { type: 'gradient', gradient: { opacityFrom: 0.6, opacityTo: 0.1 } }
            };

            const optionsPie = {
                series: [], // percentages
                chart: { type: 'radialBar', height: 240, fontFamily: 'Nunito, sans-serif' },
                colors: ['#3b82f6', '#10b981', '#ef4444'], // Blue (Est), Green (Act), Red (Lost)
                plotOptions: {
                    radialBar: {
                        hollow: { size: '30%' },
                        track: { background: '#f1f5f9', strokeWidth: '100%', margin: 5 },
                        dataLabels: {
                            name: { fontSize: '14px', color: '#64748b' },
                            value: { fontSize: '16px', fontWeight: 'bold', color: '#1e293b' },
                            total: {
                                show: true,
                                label: 'Earnings',
                                formatter: function (w) {
                                    // Hacky way to access original total if needed, or just static text
                                    return 'Distribution';
                                }
                            }
                        }
                    }
                },
                labels: [],
                stroke: { lineCap: 'round' },
                legend: { show: true, position: 'bottom', fontSize: '12px', markers: { radius: 12 } }
            };

            // --- Initialization ---
            const chartLine = new ApexCharts(document.querySelector("#bookingLineChart"), optionsLine);
            const chartPie = new ApexCharts(document.querySelector("#earningPieChart"), optionsPie);
            chartLine.render();
            chartPie.render();

            // --- Flatpickr Helpers ---
            function initDateFilter(filterId, dateInputId, chartType) {
                const filterEl = document.getElementById(filterId);
                const dateEl = document.getElementById(dateInputId);

                const fp = flatpickr("#" + dateInputId, {
                    mode: "range",
                    dateFormat: "Y-m-d",
                    onClose: function (selectedDates, dateStr, instance) {
                        if (selectedDates.length === 2) {
                            fetchData(chartType, 'custom', dateStr);
                        }
                    }
                });

                filterEl.addEventListener('change', function () {
                    const val = this.value;
                    if (val === 'custom') {
                        dateEl.classList.remove('d-none');
                        fp.open();
                    } else {
                        dateEl.classList.add('d-none');
                        fetchData(chartType, val);
                    }
                });
            }

            // Init Filters
            initDateFilter('lineFilter', 'lineDateRange', 'line');
            initDateFilter('pieFilter', 'pieDateRange', 'pie');

            // --- Data Fetching ---
            function fetchData(chartType, filter, dates = null) {
                const url = `{{ route('admin.dashboard.charts') }}?chart=${chartType}&filter=${filter}` + (dates ? `&dates=${dates}` : '');

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (chartType === 'line' && data.line) {
                            chartLine.updateOptions({
                                xaxis: { categories: data.line.labels },
                                series: data.line.series
                            });
                        }
                        if (chartType === 'pie' && data.pie) {
                            // Convert values to percentages for RadialBar
                            const rawValues = data.pie.series; // [Est, Act, Lost]
                            const maxVal = rawValues[0] > 0 ? rawValues[0] : 1;
                            const percentages = rawValues.map(v => parseFloat(((v / maxVal) * 100).toFixed(1)));

                            // Format labels to include real values
                            const labels = data.pie.labels.map((l, i) => `${l}: ${rawValues[i]}`);

                            chartPie.updateOptions({
                                labels: labels,
                                series: percentages,
                                plotOptions: {
                                    radialBar: {
                                        dataLabels: {
                                            total: {
                                                formatter: function (w) {
                                                    return rawValues[0]; // Show Total Estimated in center
                                                }
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    })
                    .catch(error => console.error(`Error fetching ${chartType} chart data:`, error));
            }

            // Initial Load for both
            fetchData('line', 'today');
            fetchData('pie', 'today');
        });
    </script>
@endpush