<!-- jQuery and jQuery Validation -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
<script src="{{ asset('js/filament-custom-validation.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/filament-custom-validation.css') }}">

<script>
// Debug script to verify jQuery is loading
$(document).ready(function() {
    console.log('jQuery is loaded and working!');
    console.log('jQuery version:', $.fn.jquery);
    
    // Check if validation plugin is loaded
    if ($.validator) {
        console.log('jQuery validation plugin is loaded!');
    } else {
        console.log('jQuery validation plugin is NOT loaded!');
    }
    
    // Check if our custom validation file is loaded
    if (typeof initializeCustomValidation === 'function') {
        console.log('Custom validation file is loaded!');
    } else {
        console.log('Custom validation file is NOT loaded!');
    }
});
</script> 