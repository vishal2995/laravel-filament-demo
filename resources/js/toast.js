import Toastify from 'toastify-js';

// Toast helper functions
function showToast(message, type = 'success') {
    let backgroundColor = '#10B981'; // Default green for success
    
    switch(type) {
        case 'success':
            backgroundColor = '#10B981'; // Green
            break;
        case 'error':
            backgroundColor = '#EF4444'; // Red
            break;
        case 'warning':
            backgroundColor = '#F59E0B'; // Yellow
            break;
        case 'info':
            backgroundColor = '#3B82F6'; // Blue
            break;
    }
    
    Toastify({
        text: message,
        duration: 10000, // 10 seconds
        gravity: "top",
        position: "right",
        backgroundColor: backgroundColor,
        stopOnFocus: true,
        close: true,
        style: {
            borderRadius: '8px',
            fontSize: '14px',
            fontWeight: '500',
        }
    }).showToast();
}

window.showToast = showToast;
export { showToast }; 