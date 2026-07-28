<div aria-live="polite" aria-atomic="true" class="position-fixed" style="top: 1rem; right: 1rem; z-index: 1080;">
    <div id="toast-stack" class="toast-container"></div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var $ = window.jQuery;
                var stack = document.getElementById('toast-stack');

                function showToast(message, type) {
                    var classes = type === 'success' ? 'bg-success text-white' : 'bg-danger text-white';
                    var toast = document.createElement('div');
                    toast.className = 'toast ' + classes;
                    toast.setAttribute('role', 'alert');
                    toast.setAttribute('aria-live', 'assertive');
                    toast.setAttribute('aria-atomic', 'true');
                    toast.style.minWidth = '280px';
                    toast.style.marginBottom = '0.5rem';
                    toast.innerHTML = `
                        <div class="d-flex align-items-center">
                            <div class="toast-body">${message}</div>
                            <button type="button" class="ml-2 mb-1 close mr-2" data-dismiss="toast" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    `;
                    stack.appendChild(toast);
                    if ($ && $.fn.toast) {
                        $(toast).toast({
                            delay: 4000,
                            autohide: true
                        }).toast('show');
                    } else {
                        // Fallback if Bootstrap's toast plugin isn't available
                        toast.classList.add('show');
                        setTimeout(function() {
                            toast.parentNode && toast.parentNode.removeChild(toast);
                        }, 4000);
                    }
                }

                @if (session('success'))
                    showToast(@json(session('success')), 'success');
                @endif
                @if (session('error'))
                    showToast(@json(session('error')), 'error');
                @endif
            });
        </script>
    @endpush
</div>
