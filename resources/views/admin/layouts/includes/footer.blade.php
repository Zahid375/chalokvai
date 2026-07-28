<!-- Footer -->
<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Chalok Vai 2026</span>
        </div>
    </div>
</footer>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.withdraw-action-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    var action = form.querySelector('.withdraw-action-select').value;
                    if (action === 'paid') {
                        if (!confirm(
                                'Are you sure you want to mark this withdraw as PAID? This will debit the driver wallet.'
                                )) {
                            e.preventDefault();
                            return false;
                        }
                    }
                });
            });
        });
    </script>
@endpush
<!-- End of Footer -->
