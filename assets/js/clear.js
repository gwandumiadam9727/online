
// Auto-clear form if success message exists
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.alert.success');
    const form = document.getElementById('registerForm');
    
    if (successAlert && form) {
        // Clear form fields
        form.reset();
        
    }
});
