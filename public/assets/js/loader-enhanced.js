/**
 * Enhanced Loader Logic
 * Ensures content is fully loaded before hiding the spinner to prevent FOUC.
 */
window.addEventListener('load', function() {
    var load_screen = document.getElementById("load_screen");

    if (load_screen) {
        // Add fade-out class defined in CSS
        load_screen.classList.add('fade-out');

        // Remove from DOM after transition completes
        setTimeout(function() {
            load_screen.remove();
        }, 500); // Matches CSS transition duration
    }
});

// Fallback: If window.load takes too long (e.g. slow 3rd party script), force remove after 3 seconds
setTimeout(function() {
    var load_screen = document.getElementById("load_screen");
    if (load_screen && !load_screen.classList.contains('fade-out')) {
        load_screen.classList.add('fade-out');
        setTimeout(() => load_screen.remove(), 500);
    }
}, 3000);
