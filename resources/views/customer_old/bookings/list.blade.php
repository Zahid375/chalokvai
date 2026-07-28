{{-- Moved bookings list content --}}
@include('customer.tabs.bookings_list')

{{-- Booking list partial used inside dashboard Bookings tab --}}
<div id="booking-detail-pane" style="display: none; margin-bottom: 1rem;"></div>

<div class="content-section">
    @if ($bookings->count() > 0)
        <div class="bookings-table" id="bookings-list-container">
            @foreach ($bookings as $booking)
                <div class="booking-card">
                    <div class="booking-card-header">
                        <div class="booking-id">
                            <strong>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div class="booking-status status-{{ $booking->booking_status }}">
                            {{ ucfirst($booking->booking_status) }}
                        </div>
                    </div>

                    <div class="booking-card-body">
                        <div class="booking-main-info">
                            <div class="service-type">
                                <i
                                    class="fas fa-{{ $booking->service_type === 'hourly' ? 'clock' : ($booking->service_type === 'daily' ? 'calendar' : 'map-marker-alt') }}"></i>
                                <span>{{ ucfirst(str_replace('_', ' ', $booking->service_type)) }} Service</span>
                            </div>

                            <div class="booking-locations">
                                <div class="location-item">
                                    <i class="fas fa-map-marker-alt text-success"></i>
                                    <span>{{ $booking->pickup_location }}</span>
                                </div>
                                @if ($booking->destination)
                                    <div class="location-item">
                                        <i class="fas fa-flag text-danger"></i>
                                        <span>{{ $booking->destination }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="booking-details-grid">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $booking->created_at->format('M d, Y') }}</span>
                            </div>
                            @if ($booking->pickup_time)
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ $booking->pickup_time ? $booking->pickup_time->format('g:i A') : 'Not specified' }}</span>
                                </div>
                            @endif
                            @if ($booking->car_type)
                                <div class="detail-item">
                                    <i class="fas fa-car"></i>
                                    <span>{{ $booking->car_type }}</span>
                                </div>
                            @endif
                            @if ($booking->payment_method)
                                <div class="detail-item">
                                    <i class="fas fa-credit-card"></i>
                                    <span>{{ ucfirst($booking->payment_method) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="booking-card-footer">
                        <div class="booking-actions">
                            <a href="#" data-id="{{ $booking->id }}" class="btn btn-outline btn-sm view-booking">
                                <i class="fas fa-eye"></i>
                                View Details
                            </a>

                            @if ($booking->booking_status === 'pending')
                                <form method="POST" action="{{ route('customer.booking.cancel', $booking->id) }}"
                                    style="display: inline;"
                                    onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times"></i>
                                        Cancel
                                    </button>
                                </form>
                            @endif

                            @if ($booking->booking_status === 'completed' && !$booking->ride_rating)
                                <button type="button" class="btn btn-warning btn-sm"
                                    onclick="openRatingModal({{ $booking->id }})">
                                    <i class="fas fa-star"></i>
                                    Rate
                                </button>
                            @endif
                        </div>

                        @if ($booking->actual_fare)
                            <div class="booking-fare">
                                <strong>৳{{ number_format($booking->actual_fare, 2) }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-container" id="bookings-pagination">
            {{ $bookings->withQueryString()->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3>No bookings found</h3>
            <p>{{ request('search') || request('status') !== 'all' ? 'Try adjusting your filters or search terms.' : 'Start your journey by creating your first booking.' }}
            </p>
            @if (!request('search') && request('status') === 'all')
                <a href="/" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus"></i>
                    Create First Booking
                </a>
            @endif
        </div>
    @endif
</div>

<script>
    // AJAX load booking details into booking-detail-pane
    document.addEventListener('click', function (e) {
        const target = e.target.closest('.view-booking');
        if (!target) return;
        e.preventDefault();
        const id = target.getAttribute('data-id');
        if (!id) return;

        const pane = document.getElementById('booking-detail-pane');
        pane.style.display = 'block';
        pane.innerHTML = '<div class="loading">Loading booking details...</div>';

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
            pane.innerHTML = '<div class="error">Unable to load booking details.</div>';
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


