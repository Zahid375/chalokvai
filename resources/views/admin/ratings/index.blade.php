@extends('admin.layouts.main')

@section('title', 'Ratings Management')

@section('content')
    @can('rating.view')
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Ratings Management</h1>
                    <div class="text-muted small">Update and manage customer and driver ratings</div>
                </div>
                @can('rating.create')
                    <a href="{{ route('admin.ratings.create') }}" class="btn btn-primary d-inline-flex align-items-center px-4 py-2"
                        id="giveRatingBtn" style="border-radius:12px;font-weight:600;">
                        <i class="fas fa-plus mr-2"></i> Give Rating
                    </a>
                @endcan
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" id="ratingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="customer-tab" data-toggle="tab" data-target="#customer"
                                type="button" role="tab" aria-controls="customer" aria-selected="true">Customer
                                Ratings</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="driver-tab" data-toggle="tab" data-target="#driver" type="button"
                                role="tab" aria-controls="driver" aria-selected="false">Driver Ratings</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="ratingsTabsContent">
                        <!-- Customer Ratings Tab -->
                        <div class="tab-pane fade show active" id="customer" role="tabpanel" aria-labelledby="customer-tab">

                            <div class="card shadow-sm rating-card mb-4">
                                <div class="card-body">
                                    <h4 class="rating-title">Top Rated Customers (Avg)</h4>
                                    <div class="rating-list mt-3">
                                        @forelse($topCustomers as $item)
                                            <div class="rating-item">
                                                <div class="d-flex align-items-center">
                                                    <div class="rating-avatar">
                                                        {{ strtoupper(mb_substr($item->name ?? 'U', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="rating-name">{{ $item->name ?? 'Unknown' }}</div>
                                                        <div class="rating-stars">
                                                            @php
                                                                $avg = isset($item->avg_score)
                                                                    ? (float) $item->avg_score
                                                                    : (float) ($item->score ?? 0);
                                                                $filled = floor($avg);
                                                                $empty = 5 - $filled;
                                                                $block = $item->block_rating ?? null;
                                                            @endphp
                                                            @for ($i = 0; $i < $filled; $i++)
                                                                <i class="fas fa-star"></i>
                                                            @endfor
                                                            @for ($i = 0; $i < $empty; $i++)
                                                                <i class="far fa-star"></i>
                                                            @endfor
                                                            <span class="rating-score">
                                                                {{ number_format($avg, 1) }}
                                                                <small class="text-muted">
                                                                    ({{ $item->ratings_count ?? 1 }})
                                                                </small>
                                                                @if (!is_null($block))
                                                                    / {{ number_format($block, 1) }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="trend-up mr-3"><i class="fas fa-arrow-trend-up"></i></div>
                                                    @php $hasBlock = !is_null($item->block_rating ?? null); @endphp
                                                    @can('rating.block_customer')
                                                        @if ($hasBlock)
                                                            <form method="POST" action="{{ route('admin.ratings.unblock') }}"
                                                                style="display:inline;">
                                                                @csrf
                                                                <input type="hidden" name="user_id" value="{{ $item->id }}">
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                                    Unblock
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-outline-danger block-rating-btn"
                                                                data-user-id="{{ $item->id }}"
                                                                data-user-name="{{ $item->name ?? 'Unknown' }}"
                                                                data-current-block-rating="{{ $item->block_rating ?? '' }}">
                                                                Block Rating
                                                            </button>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-muted">No data yet</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Driver Ratings Tab -->
                        <div class="tab-pane fade" id="driver" role="tabpanel" aria-labelledby="driver-tab">

                            <div class="card shadow-sm rating-card">
                                <div class="card-body">
                                    <h4 class="rating-title">Top Rated Drivers (Avg)</h4>
                                    <div class="rating-list mt-3">
                                        @forelse($topDrivers as $item)
                                            <div class="rating-item">
                                                <div class="d-flex align-items-center">
                                                    <div class="rating-avatar">
                                                        {{ strtoupper(mb_substr($item->name ?? 'U', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="rating-name">{{ $item->name ?? 'Unknown' }}</div>
                                                        <div class="rating-stars">
                                                            @php
                                                                $avg = isset($item->avg_score)
                                                                    ? (float) $item->avg_score
                                                                    : (float) ($item->score ?? 0);
                                                                $filled = floor($avg);
                                                                $empty = 5 - $filled;
                                                                $block = $item->block_rating ?? null;
                                                            @endphp
                                                            @for ($i = 0; $i < $filled; $i++)
                                                                <i class="fas fa-star"></i>
                                                            @endfor
                                                            @for ($i = 0; $i < $empty; $i++)
                                                                <i class="far fa-star"></i>
                                                            @endfor
                                                            <span class="rating-score">
                                                                {{ number_format($avg, 1) }}
                                                                <small class="text-muted">
                                                                    ({{ $item->ratings_count ?? 1 }})
                                                                </small>
                                                                @if (!is_null($block))
                                                                    / {{ number_format($block, 1) }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="trend-up mr-3"><i class="fas fa-arrow-trend-up"></i></div>
                                                    @php $hasBlock = !is_null($item->block_rating ?? null); @endphp
                                                    @can('rating.block_driver')
                                                        @if ($hasBlock)
                                                            <form method="POST" action="{{ route('admin.ratings.unblock') }}"
                                                                style="display:inline;">
                                                                @csrf
                                                                <input type="hidden" name="user_id" value="{{ $item->id }}">
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                                    Unblock
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-outline-danger block-rating-btn"
                                                                data-user-id="{{ $item->id }}"
                                                                data-user-name="{{ $item->name ?? 'Unknown' }}"
                                                                data-current-block-rating="{{ $item->block_rating ?? '' }}">
                                                                Block Rating
                                                            </button>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-muted">No data yet</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <!-- Select2 JS -->
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <script>
                (function () {
                    const custSelect = document.getElementById('customerSelect');
                    const custRating = document.getElementById('customerRating');
                    const custBtn = document.getElementById('customerUpdateBtn');
                    const drvSelect = document.getElementById('driverSelect');
                    const drvRating = document.getElementById('driverRating');
                    const drvBtn = document.getElementById('driverUpdateBtn');
                    const blockButtons = document.querySelectorAll('.block-rating-btn');
                    const blockModal = document.getElementById('blockRatingModal');
                    const blockUserIdInput = document.getElementById('blockRatingUserId');
                    const blockUserNameSpan = document.getElementById('blockRatingUserName');
                    const blockRatingInput = document.getElementById('blockRatingInput');

                    function toggleBtn(selectEl, ratingEl, btn) {
                        const hasSel = !!(selectEl && selectEl.value);
                        const val = parseFloat(ratingEl && ratingEl.value);
                        const valid = !isNaN(val) && val >= 0 && val <= 5;
                        btn.disabled = !(hasSel && valid);
                    }

                    ;
                    ['change', 'input'].forEach(evt => {
                        custSelect && custSelect.addEventListener(evt, () => toggleBtn(custSelect, custRating,
                            custBtn));
                        custRating && custRating.addEventListener(evt, () => toggleBtn(custSelect, custRating,
                            custBtn));
                        drvSelect && drvSelect.addEventListener(evt, () => toggleBtn(drvSelect, drvRating, drvBtn));
                        drvRating && drvRating.addEventListener(evt, () => toggleBtn(drvSelect, drvRating, drvBtn));
                    });

                    // Initialize Select2 for searchable dropdowns if jQuery is available
                    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
                        jQuery('#customerSelect').select2({
                            theme: 'bootstrap4',
                            placeholder: 'Choose a customer',
                            allowClear: true,
                            width: '100%',
                            tags: false,
                            multiple: false,
                            dropdownAutoWidth: true
                        }).on('change', function () {
                            toggleBtn(custSelect, custRating, custBtn);
                        });

                        jQuery('#driverSelect').select2({
                            theme: 'bootstrap4',
                            placeholder: 'Choose a driver',
                            allowClear: true,
                            width: '100%',
                            tags: false,
                            multiple: false,
                            dropdownAutoWidth: true
                        }).on('change', function () {
                            toggleBtn(drvSelect, drvRating, drvBtn);
                        });
                    }

                    // Block rating modal behavior
                    if (blockButtons && blockButtons.length && window.jQuery && typeof jQuery.fn.modal === 'function') {
                        blockButtons.forEach(btn => {
                            btn.addEventListener('click', function () {
                                const userId = this.dataset.userId;
                                const userName = this.dataset.userName || 'Customer';
                                const current = this.dataset.currentBlockRating || '';

                                if (blockUserIdInput) blockUserIdInput.value = userId;
                                if (blockUserNameSpan) blockUserNameSpan.textContent = userName;
                                if (blockRatingInput) blockRatingInput.value = current;

                                jQuery(blockModal).modal('show');
                            });
                        });
                    }
                })();
            </script>
        @endpush

        @push('styles')
            <!-- Select2 CSS + Bootstrap 4 theme -->
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.3/dist/select2-bootstrap4.min.css"
                rel="stylesheet" />
            <style>
                /* Match all form text to black except placeholders */
                .card-body label,
                .card-body .form-group,
                .card-body .form-control,
                .card-body .select2-selection__rendered,
                .card-body .select2-selection__placeholder {
                    color: #111 !important;
                }

                .card-body .form-control::placeholder {
                    color: #888 !important;
                    opacity: 1;
                }

                .select2-container--bootstrap4 .select2-selection__rendered {
                    color: #111 !important;
                }

                .select2-container--bootstrap4 .select2-selection__placeholder {
                    color: #888 !important;
                }

                /* Gradient button style from New Booking */
                .btn-gradient {
                    background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%) !important;
                    color: #fff !important;
                    border: none !important;
                    border-radius: 12px !important;
                    font-weight: 600;
                    box-shadow: 0 6px 18px rgba(37, 117, 252, 0.15);
                    transition: opacity 0.15s;
                }

                .btn-gradient:hover,
                .btn-gradient:focus {
                    opacity: 0.95;
                    color: #fff !important;
                }

                /* Match admin panel select and button design */
                .select2-container--bootstrap4 .select2-selection {
                    border-radius: 12px !important;
                    border: 1px solid #e5e7eb !important;
                    min-height: 38px !important;
                    font-size: 1rem;
                    font-weight: 500;
                    background: #fff !important;
                    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.02);
                    padding: 0 !important;
                    display: flex;
                    align-items: center;
                }

                .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
                    color: #111827;
                    line-height: 38px !important;
                    padding-left: 16px !important;
                    padding-right: 32px !important;
                    font-size: 1rem;
                    font-weight: 500;
                }

                .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
                    height: 38px !important;
                    right: 10px;
                    top: 0;
                    width: 28px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .select2-container--bootstrap4 .select2-selection:focus,
                .select2-container--bootstrap4 .select2-selection--single:focus {
                    border-color: #b6d4fe !important;
                    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15) !important;
                    outline: none !important;
                }

                /* Button gradient (optional, uncomment if you want gradient like .btn-gradient) */
                /*
                                                                                                .btn-primary {
                                                                                                    background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%) !important;
                                                                                                    color: #fff !important;
                                                                                                    border: none !important;
                                                                                                    box-shadow: 0 6px 18px rgba(37, 117, 252, 0.15);
                                                                                                }
                                                                                                .btn-primary:hover {
                                                                                                    opacity: 0.95;
                                                                                                    color: #fff !important;
                                                                                                }
                                                                                                */
                /* Ensure Select2 stretches full width and matches theme */
                .select2-container {
                    width: 100% !important;
                }

                .rating-card {
                    border-radius: 16px;
                }

                .rating-title {
                    font-weight: 800;
                    color: #111 !important;
                }

                /* Section titles (Add Customer/Driver Rating) */
                .card-title {
                    color: #111 !important;
                    font-weight: 700;
                }

                /* Tab text color */
                .nav-tabs .nav-link,
                .nav-tabs .nav-link.active {
                    color: #111 !important;
                    font-weight: 600;
                }

                .rating-list {
                    display: flex;
                    flex-direction: column;
                    gap: 16px;
                }

                .rating-item {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding: 18px 20px;
                    border: 1px solid #e5e7eb;
                    border-radius: 16px;
                    background: #fff;
                    transition: background-color .15s ease, border-color .15s ease;
                }

                .rating-item:hover {
                    background: #f8fafc;
                    border-color: #dbeafe;
                }

                .rating-avatar {
                    width: 48px;
                    height: 48px;
                    border-radius: 50%;
                    margin-right: 14px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #fff;
                    font-weight: 700;
                    background: linear-gradient(135deg, #6366F1, #06B6D4);
                }

                .rating-name {
                    font-size: 20px;
                    font-weight: 700;
                    color: #111827;
                }

                .rating-stars {
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    margin-top: 6px;
                    color: #06B6D4;
                }

                .rating-stars .fa-star {
                    color: #06B6D4;
                }

                .rating-stars .fa-star.filled {
                    color: #06B6D4;
                }

                .rating-stars .fa-star-half-alt {
                    color: #06B6D4;
                }

                .rating-stars .fa-star,
                .rating-stars .fa-star-half-alt,
                .rating-stars .fa-star-o {
                    font-size: 14px;
                }

                .rating-score {
                    margin-left: 6px;
                    color: #374151;
                    font-weight: 600;
                }

                .trend-up i {
                    color: #06B6D4;
                }

                .trend-neutral i {
                    color: #06B6D4;
                    opacity: .6;
                }

                .trend-down i {
                    color: #ef4444;
                }
            </style>
        @endpush

        <!-- Block Rating Modal -->
        <div class="modal fade" id="blockRatingModal" tabindex="-1" role="dialog" aria-labelledby="blockRatingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.ratings.block') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="blockRatingModalLabel">Block Rating for
                                <span id="blockRatingUserName"></span>
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="user_id" id="blockRatingUserId">
                            <div class="form-group">
                                <label for="blockRatingInput">Block Rating (0–5)</label>
                                <input type="number" step="0.1" min="0" max="5" name="block_rating" id="blockRatingInput"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Save Block Rating</button>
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