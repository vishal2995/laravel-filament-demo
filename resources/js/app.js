import './bootstrap';
import Alpine from 'alpinejs';
import Toastify from 'toastify-js';
import 'toastify-js/src/toastify.css';
import './toast';
import $ from 'jquery';
import 'select2';
import 'select2/dist/css/select2.css';

// Initialize Alpine.js only if not already initialized
if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}

// Make Toastify available globally
window.Toastify = Toastify;

// Set up CSRF token for all AJAX requests - moved to DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (token && typeof window.axios !== 'undefined') {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
    }
});

// Initialize Select2 for Livewire components
document.addEventListener('livewire:load', function() {
    console.log('Livewire loaded, initializing Select2...');
    
    // Initialize Select2 on page load
    initializeSelect2();
    
    // Re-initialize Select2 after Livewire updates
    document.addEventListener('livewire:update', function() {
        console.log('Livewire updated, re-initializing Select2...');
        initializeSelect2();
    });
});

function initializeSelect2() {
    $('.select2').each(function() {
        if (!$(this).hasClass('select2-hidden-accessible')) {
            $(this).select2({
                placeholder: 'Select an option',
                allowClear: true,
                width: '100%'
            });
            
            // Sync changes back to Livewire
            $(this).on('change', function() {
                const value = $(this).val();
                const id = $(this).attr('id');
                const index = id.split('-')[1]; // Get index from id like "product-0"
                
                // Dispatch Livewire event
                Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id')).call('updateSelect2Value', index, value);
            });
        }
    });
}
