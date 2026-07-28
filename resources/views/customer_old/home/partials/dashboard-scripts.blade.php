<script>
    // moved dashboard scripts (previously at customer/partials/dashboard-scripts.blade.php)
    // Success/Error messages from session
    @if (session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif
    @if (session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
                <div class="toast-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => { toast.classList.remove('show'); setTimeout(()=>toast.remove(),300); }, 4000);
    }
</script>


