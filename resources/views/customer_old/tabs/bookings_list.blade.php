{{-- Bookings Tab (header and search removed as requested) --}}

<!-- Booking Details Pane (embedded) -->
<div id="booking-detail-pane" style="display: none; margin-bottom: 1rem;"></div>

{{-- Header for bookings list (no back arrow) --}}
@include('customer.layouts.header', [
    'hideBack' => true,
    'headerTitle' => 'My Bookings',
    'headerSubtitle' => 'Manage all your bookings'
])

<style>
    /* Force nav-pills to render horizontally and remove bullets if other CSS interferes */
    .nav.nav-pills {
        display: flex !important;
        gap: 12px;
        align-items: center;
        list-style: none !important;
        padding-left: 0 !important;
        margin-bottom: 0 !important;
        flex-wrap: wrap;
    }
    .nav.nav-pills .nav-item { margin: 0; }
    .nav.nav-pills .nav-link { display: inline-flex; align-items: center; padding: 10px 18px; border-radius: 10px; }
    .nav.nav-pills .nav-link.active { background-color: #6b46c1 !important; color: #fff !important; box-shadow: 0 6px 12px rgba(107,70,193,0.12); }

    /* Ensure the search input uses full width inside the input-group on this page */
    .input-group.shadow-sm.rounded.bg-white.p-3 { padding: 12px !important; }
    .input-group.shadow-sm.rounded.bg-white.p-3 .form-control { border: 0 !important; box-shadow: none !important; }

    /* Reset list-style for any ul inside this page to avoid bullets */
    .bookings-container ul { list-style: none; margin: 0; padding: 0; }
</style>

<div class="container my-4">
    <div class="row mb-3">
        <div class="col-12">
            <ul class="nav nav-pills bg-white p-3 rounded shadow-sm">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.bookings') && !request('status') ? 'active' : '' }}" href="{{ route('customer.bookings') }}">All Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('status') === 'pending' ? 'active' : '' }}" href="{{ route('customer.bookings', ['status' => 'pending']) }}">Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('status') === 'completed' ? 'active' : '' }}" href="{{ route('customer.bookings', ['status' => 'completed']) }}">Completed</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <form method="GET" action="{{ route('customer.bookings') }}">
                <div class="input-group shadow-sm rounded bg-white p-3">
                    <span class="input-group-text bg-white border-0"><i class="fas fa-search text-secondary"></i></span>
                    <input type="search" name="search" class="form-control border-0" placeholder="Search by customer name, booking ID, or phone..." value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if ($bookings->count() > 0)
                @foreach ($bookings as $booking)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body position-relative">
                            <span class="position-absolute top-0 end-0 m-3">
                                @php
                                    $status = $booking->booking_status;
                                    $badgeClass = match($status) {
                                        'completed' => 'bg-success text-white',
                                        'pending' => 'bg-warning text-dark',
                                        'confirmed' => 'bg-info text-white',
                                        'cancelled' => 'bg-danger text-white',
                                        default => 'bg-secondary text-white'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill">{{ ucfirst($status) }}</span>
                            </span>

                            <h5 class="card-title mb-1 fw-bold">{{ $booking->customer_name ?? 'Customer' }}</h5>
                            <div class="text-muted mb-3">Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <small class="text-muted d-block"><i class="fas fa-calendar-alt me-2"></i> Pickup Time</small>
                                        <div class="fw-bold">{{ $booking->pickup_time ? $booking->pickup_time->format('M d, Y \\a\\t g:i A') : $booking->created_at->format('M d, Y \\a\\t g:i A') }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block"><i class="fas fa-user me-2"></i> Contact</small>
                                        <div class="fw-bold">{{ $booking->customer_phone ?? ($booking->user->phone ?? '-') }}</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Location</small>
                                        <div class="fw-bold">{{ $booking->pickup_location ?? '-' }}{{ $booking->city ? ', ' . $booking->city : '' }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block">Service</small>
                                        <div class="fw-bold">{{ ucfirst($booking->service_type ?? '-') }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block">Fare</small>
                                        <div class="text-primary fw-bold">৳{{ number_format($booking->actual_fare ?? $booking->estimated_fare ?? 0, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-center">
                    {{ $bookings->withQueryString()->links() }}
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-times fa-2x text-muted"></i>
                        <h5 class="mt-2">No bookings found</h5>
                        <p class="text-muted">{{ request('search') || request('status') !== 'all' ? 'Try adjusting your filters or search terms.' : 'Start your journey by creating your first booking.' }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Rating Modal -->
<div class="modal" id="ratingModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Rate Your Experience</h3>
            <button class="close-btn" onclick="closeRatingModal()">&times;</button>
        </div>
        <form id="ratingForm" method="POST">
            @csrf
            <div class="modal-body">
                <div class="rating-section">
                    <label>How was your ride?</label>
                    <div class="star-rating">
                        <input type="radio" name="rating" value="5" id="star5">
                        <label for="star5" class="star">★</label>
                        <input type="radio" name="rating" value="4" id="star4">
                        <label for="star4" class="star">★</label>
                        <input type="radio" name="rating" value="3" id="star3">
                        <label for="star3" class="star">★</label>
                        <input type="radio" name="rating" value="2" id="star2">
                        <label for="star2" class="star">★</label>
                        <input type="radio" name="rating" value="1" id="star1">
                        <label for="star1" class="star">★</label>
                    </div>
                </div>

                <div class="feedback-section">
                    <label for="feedback">Additional Comments (Optional)</label>
                    <textarea name="feedback" id="feedback" rows="4" placeholder="Share your experience..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeRatingModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit Rating</button>
            </div>
        </form>
    </div>
</div>

<style>
    .filters-form {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: auto auto 1fr;
        gap: 1rem;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-group label {
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #495057;
    }

    .filter-group select,
    .filter-group input {
        padding: 0.5rem;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
        justify-self: end;
    }

    .bookings-table {
        margin-top: 1rem;
    }

    /* Outer container and booking card styles */
    .bookings-panel {
        background: transparent;
        border-radius: 12px;
        padding: 0;
        box-shadow: none;
        border: 0;
        margin: 18px 0;
    }

    .search-card .input-group {
        display:flex;
        align-items:center;
        gap:12px;
        padding:12px 16px;
        border-radius:10px;
        border:1px solid #e9eef2;
        background:#fff;
    }
    .search-card .input-group input[type="search"] { font-size:16px; border:0; outline:0; width:100%; }

    .booking-card {
        background:#fff;
        border-radius:12px;
        padding:20px;
        margin-bottom:18px;
        border:1px solid #e6eefc;
        box-shadow: 0 8px 24px rgba(15,23,42,0.06);
        transition:transform .12s ease, box-shadow .12s ease;
    }

    .booking-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 40px rgba(15,23,42,0.08);
    }

    .booking-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 18px;
        background: transparent;
        border-bottom: 1px solid rgba(14, 34, 84, 0.04);
    }

    .booking-id {
        font-family: 'Courier New', monospace;
        color: #495057;
    }

    .booking-card-body {
        padding: 1.25rem 1.5rem;
        background: #fff;
        border-radius: 0 0 12px 12px;
    }
    .booking-meta .customer-name { font-size:18px; font-weight:800; color:#111827; }
    .booking-meta .booking-ref { color:#6c757d; margin-top:6px; font-size:13px; }
    .booking-status { padding:8px 14px; border-radius:12px; font-weight:700; text-transform:capitalize; }
    .booking-status.status-completed { background:#d1f2de; color:#0f5132; border:1px solid #c7f0d6; }
    .booking-status.status-pending { background:#fff5e6; color:#663c00; border:1px solid #ffe9bf; }
    .booking-status.status-confirmed { background:#e6f7fa; color:#064047; border:1px solid #cdeff2; }
    .booking-status.status-cancelled { background:#fdecea; color:#721c24; border:1px solid #f8d7da; }

    .booking-grid { display:grid; grid-template-columns: 1fr 1fr; gap:18px; align-items:start; }
    .left-col .small-label, .right-col .small-label { color:#6c757d; font-size:13px; margin-bottom:6px; display:flex; align-items:center; gap:8px; }
    .left-col .large-value, .right-col .large-value { font-weight:700; color:#111827; font-size:16px; }
    .fare-amount { color:#6b46c1; font-weight:800; font-size:18px; margin-top:6px; }
    .booking-card-footer { background: rgba(242,244,255,0.6); padding:12px 18px; border-radius:8px; margin-top:14px; display:flex; justify-content:space-between; align-items:center; }
    .booking-actions .btn { margin-right:8px; }

    .service-type {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 1rem;
    }

    .booking-locations {
        margin-bottom: 1rem;
    }

    .location-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .booking-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 0.75rem;
    }
    .booking-icon-left { flex: 0 0 auto; background: linear-gradient(135deg,#f59e0b,#fbbf24); }
    .booking-icon-left.status-pending { background: linear-gradient(135deg,#f59e0b,#fbbf24); }
    .booking-icon-left.status-confirmed { background: linear-gradient(135deg,#06b6d4,#14b8a6); }
    .booking-icon-left.status-completed { background: linear-gradient(135deg,#16a34a,#34d399); }
    .booking-icon-left.status-cancelled { background: linear-gradient(135deg,#ef4444,#fca5a5); }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: #6c757d;
    }

    .booking-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
    }

    .booking-actions {
        display: flex;
        gap: 0.5rem;
    }

    .booking-fare {
        font-size: 1.1rem;
        color: #28a745;
    }

    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background: #e0a800;
    }

    .text-success {
        color: #28a745;
    }

    .text-danger {
        color: #dc3545;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        overflow: hidden;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 1.5rem;
        border-top: 1px solid #e9ecef;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #6c757d;
    }

    .rating-section {
        margin-bottom: 1.5rem;
    }

    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        margin-top: 1rem;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating label {
        font-size: 2rem;
        color: #ddd;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .star-rating input[type="radio"]:checked~label,
    .star-rating label:hover,
    .star-rating label:hover~label {
        color: #ffc107;
    }

    .feedback-section label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .feedback-section textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        resize: vertical;
    }

    .pagination-container {
        margin-top: 2rem;
        text-align: center;
    }

    @media (max-width: 768px) {
        .filters-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .filter-actions {
            justify-self: stretch;
        }

        .booking-card-footer {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .booking-actions {
            justify-content: center;
        }

        .booking-details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    function openRatingModal(bookingId) {
        const modal = document.getElementById('ratingModal');
        const form = document.getElementById('ratingForm');
        form.action = `/customer/booking/${bookingId}/rate`;
        modal.classList.add('active');
    }

    function closeRatingModal() {
        const modal = document.getElementById('ratingModal');
        modal.classList.remove('active');
        document.getElementById('ratingForm').reset();
        document.querySelectorAll('.star-rating label').forEach(label => {
            label.style.color = '#ddd';
        });
    }
    document.getElementById('ratingModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRatingModal();
        }
    });

    // AJAX load booking details into booking-detail-pane
    document.addEventListener('click', function (e) {
        const target = e.target.closest('.view-booking');
        if (!target) return;
        e.preventDefault();
        const id = target.getAttribute('data-id');
        if (!id) return;

        const pane = document.getElementById('booking-detail-pane');
        pane.style.display = 'block';
        pane.innerHTML = '<div class=\"loading\">Loading booking details...</div>';

        fetch(`/customer/booking/${id}?ajax=1`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(r => {
            if (!r.ok) throw new Error('Failed to load');
            return r.text();
        }).then(html => {
            pane.innerHTML = html;
            // hide list and pagination
            const list = document.getElementById('bookings-list-container');
            const pagination = document.getElementById('bookings-pagination');
            if (list) list.style.display = 'none';
            if (pagination) pagination.style.display = 'none';
            // Scroll into view
            pane.scrollIntoView({ behavior: 'smooth' });
        }).catch(err => {
            pane.innerHTML = '<div class=\"error\">Unable to load booking details.</div>';
            console.error(err);
        });
    });

function handleCloseDetail(e) {
    // If clicked inside embedded dashboard, hide detail pane and show list
    e.preventDefault();
    const pane = document.getElementById('booking-detail-pane');
    if (pane) pane.style.display = 'none';
    const list = document.getElementById('bookings-list-container');
    const pagination = document.getElementById('bookings-pagination');
    if (list) list.style.display = '';
    if (pagination) pagination.style.display = '';
    // prevent default navigation
    return false;
}
</script>
