// Basic JavaScript script for Visitor Management System

document.addEventListener('DOMContentLoaded', function() {
    console.log("Visitor Management System initialized.");
    
    // Optional: Add simple form confirmation for check-out action
    const checkoutButtons = document.querySelectorAll('.btn-checkout');
    checkoutButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            if (!confirm('Are you sure you want to check out this visitor?')) {
                event.preventDefault();
            }
        });
    });
});
