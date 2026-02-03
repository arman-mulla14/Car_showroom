/**
 * Ishwarpur Car Showroom - Basic JS
 * Simple confirm for delete, etc.
 */
document.querySelectorAll('[data-confirm]').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (!confirm(this.getAttribute('data-confirm'))) e.preventDefault();
    });
});
