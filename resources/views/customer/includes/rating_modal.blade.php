<div class="modal fade" id="pendingRatingModal" tabindex="-1" role="dialog" aria-labelledby="pendingRatingModalLabel"
    aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold mx-auto" id="pendingRatingModalLabel">Rate Your Trip</h5>
                <!-- Close button is hidden by default to enforce rating, or can be shown if soft-block -->
                <button type="button" class="close position-absolute" style="right: 15px; top: 15px;"
                    data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center pt-0">
                <div class="mb-3 mt-2">
                    <img id="ratingDriverAvatar" src="" alt="Driver" class="rounded-circle shadow-sm"
                        style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <h6 class="font-weight-bold mb-1" id="ratingDriverName">Driver Name</h6>
                <p class="text-muted small mb-3">
                    <span id="ratingTripInfo">Trip Details</span>
                </p>

                <form id="persistentRatingForm">
                    @csrf
                    <input type="hidden" id="ratingBookingId" name="booking_id">

                    <div class="rating-stars mb-4 d-flex justify-content-center">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="far fa-star fa-2x mx-1 rating-star-input" data-value="{{ $i }}"
                                style="cursor: pointer; color: #ffc107; transition: transform 0.2s;"></i>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="ratingValue">

                    <!-- Feedback Container -->
                    <div id="ratingFeedbackContainer" class="d-none text-left">
                        <div id="positiveFeedbackOptions" class="d-none">
                            <p class="text-center font-weight-bold mb-2 text-success">What went well?</p>
                            <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                                @php
                                    $goodReasons = [
                                        'Driving',
                                        'Professionalism',
                                        'Driver Navigation',
                                        'Cleanliness',
                                        'Smart',
                                        'Well Behaved',
                                        'Other'
                                    ];
                                @endphp
                                @foreach($goodReasons as $reason)
                                    <button type="button" class="btn btn-outline-success btn-sm badge-reason m-1"
                                        data-reason="{{ $reason }}" style="border-radius: 20px;">
                                        {{ $reason }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div id="negativeFeedbackOptions" class="d-none">
                            <p class="text-center font-weight-bold mb-2 text-danger">What went wrong?</p>
                            <div class="d-flex flex-wrap justify-content-center gap-2 mb-3" id="badgesContainer">
                                @php
                                    $badReasons = [
                                        'Dangerous or bad driving',
                                        'Bad smell',
                                        'Rude/Unprofessional',
                                        'Over charging',
                                        'No change returned',
                                        'Distracted by phone',
                                        'Cash payment issue',
                                        'Swerves/sharp turns',
                                        'Unsafe pick-up',
                                        'Drop-off too far',
                                        'Other'
                                    ];
                                @endphp
                                @foreach($badReasons as $reason)
                                    <button type="button" class="btn btn-outline-danger btn-sm badge-reason m-1"
                                        data-reason="{{ $reason }}" style="border-radius: 20px;">
                                        {{ $reason }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div id="customFeedbackGroup" class="form-group d-none">
                            <label for="customFeedback" class="small text-muted">Tell us more details</label>
                            <textarea class="form-control" id="customFeedback" name="feedback" rows="3"
                                placeholder="Write your feedback here..."></textarea>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold shadow-sm"
                            style="border-radius: 12px; background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%); border:none;">
                            Submit Rating
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .rating-star-input:hover {
        transform: scale(1.2);
    }

    .badge-reason.active {
        color: white;
    }

    /* Specific styles for positive/negative active states */
    .btn-outline-success.badge-reason.active {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-outline-danger.badge-reason.active {
        background-color: #dc3545;
        border-color: #dc3545;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ratingStars = document.querySelectorAll('.rating-star-input');
        const ratingValueInput = document.getElementById('ratingValue');
        const feedbackContainer = document.getElementById('ratingFeedbackContainer');
        const positiveOptions = document.getElementById('positiveFeedbackOptions');
        const negativeOptions = document.getElementById('negativeFeedbackOptions');
        const customFeedbackGroup = document.getElementById('customFeedbackGroup');
        const badgeReasons = document.querySelectorAll('.badge-reason');
        const ratingForm = document.getElementById('persistentRatingForm');

        // Star Display Logic
        function updateStars(value) {
            ratingStars.forEach(star => {
                const starVal = parseInt(star.dataset.value);
                if (starVal <= value) {
                    star.classList.remove('far');
                    star.classList.add('fas');
                } else {
                    star.classList.remove('fas');
                    star.classList.add('far');
                }
            });
        }

        ratingStars.forEach(star => {
            star.addEventListener('click', function () {
                const val = parseInt(this.dataset.value);
                ratingValueInput.value = val;
                updateStars(val);

                // Show feedback container
                feedbackContainer.classList.remove('d-none');

                // Reset all badges and hide custom feedback when switching rating ranges
                badgeReasons.forEach(b => b.classList.remove('active'));
                customFeedbackGroup.classList.add('d-none');

                // Logic: Rating <= 3 is "Negative", >= 4 is "Positive"
                if (val <= 3) {
                    positiveOptions.classList.add('d-none');
                    negativeOptions.classList.remove('d-none');
                } else {
                    positiveOptions.classList.remove('d-none');
                    negativeOptions.classList.add('d-none');
                }
            });
        });

        // Badge Selection Logic
        badgeReasons.forEach(btn => {
            btn.addEventListener('click', function () {
                this.classList.toggle('active');

                // Check if "Other" is selected
                const isOther = this.dataset.reason === 'Other';
                if (isOther) {
                    if (this.classList.contains('active')) {
                        customFeedbackGroup.classList.remove('d-none');
                    } else {
                        customFeedbackGroup.classList.add('d-none');
                    }
                }
            });
        });

        // Form Submission
        ratingForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const bookingId = document.getElementById('ratingBookingId').value;
            const rating = ratingValueInput.value;

            if (!rating) {
                alert('Please select a star rating.');
                return;
            }

            const selectedReasons = [];
            document.querySelectorAll('.badge-reason.active').forEach(b => {
                selectedReasons.push(b.dataset.reason);
            });

            const feedbackVal = document.getElementById('customFeedback').value;

            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';

            fetch(`/customer/booking/${bookingId}/rate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    rating: rating,
                    feedback: feedbackVal,
                    reasons: selectedReasons
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        $('#pendingRatingModal').modal('hide');
                        // Reload page or update UI to reflect completion
                        // If we are intercepted, we might want to continue the action? 
                        // For now, simpler to reload to clear specific state or just let user click book again.
                        window.location.reload();
                    } else {
                        alert('Error submitting rating. Please try again.');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Submit Rating';
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Something went wrong.');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Rating';
                });
        });
    });
</script>