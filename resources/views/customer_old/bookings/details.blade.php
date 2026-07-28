@extends('customer.layouts.master')

@php
    // Match header and tabs with bookings list
    $headerTitle = 'My Bookings';
    $headerSubtitle = 'Manage all your bookings';
    $backUrl = route('customer.bookings');
@endphp

@push('head-styles')
<style>
    .cb-page { padding: 0 18px; max-width: 960px; margin: 0 auto 100px; }
    .cb-page .tab-bar { display:flex; gap:8px; background:#fff; padding:6px; border-radius:16px; box-shadow:0 15px 50px rgba(15,23,42,0.05); margin:10px 0 18px; }
    .cb-page .tab-bar a{ flex:1; text-align:center; padding:12px 0; border-radius:12px; font-weight:600; font-size:14px; color:#64748b; text-decoration:none; }
    .cb-page .tab-bar a.active{ background:#6d3ef7; color:#fff; box-shadow:0 15px 25px rgba(109,62,247,.35); }
</style>
@endpush

@section('content')
    <div class="cb-page">
        @php
            $tab = request('status', 'all');
            $tabLinks = [ 'all' => 'All Bookings', 'pending' => 'Pending', 'completed' => 'Completed' ];
        @endphp
        <nav class="tab-bar">
            @foreach($tabLinks as $key => $label)
                <a href="{{ route('customer.bookings', ['status' => $key]) }}" class="{{ $tab === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        @include('customer.bookings.booking_details_content', ['booking' => $booking])

        <!-- Rating Modal -->
        <div class="modal" id="ratingModal" aria-hidden="true">
            <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="rateTitle">
                <div class="modal-header">
                    <h3 id="rateTitle">Rate Your Experience</h3>
                    <button class="close-btn" type="button" onclick="closeRatingModal()" aria-label="Close">&times;</button>
                </div>
                <form method="POST" action="{{ route('customer.booking.rate', $booking->id) }}">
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
    </div>
@endsection

@push('head-styles')
<style>
    /* Details page blocks */
    .status-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:0; }
    .detail-row { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1rem; padding-bottom:1rem; border-bottom:1px solid #f8f9fa; }
    .detail-row:last-child { margin-bottom:0; padding-bottom:0; border-bottom:none; }
    .detail-row .label { font-weight:500; color:#6c757d; min-width:120px; }
    .detail-row .value { color:#495057; text-align:right; flex:1; }
    .payment-status { padding:.25rem .75rem; border-radius:20px; font-size:.8rem; font-weight:500; text-transform:uppercase; }
    .payment-status.status-pending { background:#fff3cd; color:#856404; }
    .payment-status.status-paid { background:#d4edda; color:#155724; }
    .payment-status.status-failed { background:#f8d7da; color:#721c24; }
    .fare-amount { font-size:1.2rem; font-weight:600; color:#28a745; }
    .info-section { margin-bottom:1.5rem; }
    .info-section:last-child { margin-bottom:0; }
    .info-section h5 { margin-bottom:.75rem; color:#495057; font-weight:600; }
    .info-section p { color:#6c757d; line-height:1.6; margin:0; }
    .rating-display { display:flex; align-items:center; gap:.5rem; margin-bottom:.75rem; }
    .rating-display .fas.fa-star { color:#ddd; font-size:1.2rem; }
    .rating-display .fas.fa-star.filled { color:#ffc107; }
    .rating-text { font-weight:500; color:#495057; }
    .feedback-text { background:#f8f9fa; padding:1rem; border-radius:8px; border-left:4px solid #667eea; font-style:italic; }
    .btn-danger { background:#dc3545; color:#fff; }
    .btn-danger:hover { background:#c82333; }
    .btn-warning { background:#ffc107; color:#212529; }
    .btn-warning:hover { background:#e0a800; }
    /* Modal */
    .modal { display:none; position:fixed; z-index:1050; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,.5); }
    .modal.active { display:flex; align-items:center; justify-content:center; }
    .modal-content { background:#fff; border-radius:12px; width:90%; max-width:500px; overflow:hidden; }
    .modal-header { display:flex; justify-content:space-between; align-items:center; padding:1.5rem; border-bottom:1px solid #e9ecef; }
    .modal-body { padding:1.5rem; }
    .modal-footer { display:flex; justify-content:flex-end; gap:.5rem; padding:1.5rem; border-top:1px solid #e9ecef; }
    .close-btn { background:none; border:none; font-size:1.5rem; cursor:pointer; color:#6c757d; }
    .rating-section { margin-bottom:1.5rem; }
    .star-rating { display:flex; flex-direction:row-reverse; justify-content:center; margin-top:1rem; }
    .star-rating input[type="radio"] { display:none; }
    .star-rating label { font-size:2rem; color:#ddd; cursor:pointer; transition:color .3s ease; }
    .star-rating input[type="radio"]:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label { color:#ffc107; }
    @media (max-width:768px) {
        .status-header { flex-direction:column; align-items:flex-start; gap:1rem; }
        .details-grid { grid-template-columns:1fr; }
        .detail-row { flex-direction:column; align-items:flex-start; gap:.5rem; }
        .detail-row .value { text-align:left; }
    }
</style>
@endpush

@push('scripts')
<script>
    function openRatingModal(){ document.getElementById('ratingModal')?.classList.add('active'); }
    function closeRatingModal(){ const m=document.getElementById('ratingModal'); if(!m) return; m.classList.remove('active'); m.querySelector('form')?.reset(); }
    document.addEventListener('click', function(e){ const modal=document.getElementById('ratingModal'); if(modal && e.target===modal){ closeRatingModal(); } });
</script>
@endpush