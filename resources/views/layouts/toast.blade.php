<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Session toast message found:', '{{ session('toast_message') }}');
        // Wait a bit to ensure showToast is loaded
        setTimeout(() => {
            if (typeof window.showToast === 'function') {
                showToast('{{ session('toast_message') }}', '{{ session('toast_type', 'success') }}');
            } else {
                console.error('showToast function not available');
                // Fallback: use Toastify directly
                if (typeof window.Toastify === 'function') {
                    window.Toastify({
                        text: '{{ session('toast_message') }}',
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: '#10B981',
                        stopOnFocus: true,
                        close: true,
                    }).showToast();
                }
            }
        }, 100);
    });
</script>