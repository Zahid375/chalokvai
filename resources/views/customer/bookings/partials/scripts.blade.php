<script>
    function closeRatingModal() {
        document.getElementById('ratingModal')?.classList.remove('active');
    }

    function submitRating() {
        // Implementation for submitting rating
        // This would typically involve an AJAX request or form submission
        console.log('Rating submitted');
        closeRatingModal();
    }

    // Star rating interaction
    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function () {
            const rating = this.getAttribute('data-rating');
            // update UI to show selected stars
            document.querySelectorAll('.star').forEach(s => {
                s.classList.remove('filled');
                if (s.getAttribute('data-rating') <= rating) {
                    s.classList.add('filled');
                }
            });
        });
    });
</script>