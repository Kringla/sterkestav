/**
 * Skiforeningen Den Sterke Stav – Frontend JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss flash messages after 5 seconds
    document.querySelectorAll('.flash-container .alert').forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // Close navbar on link click (mobile)
    var navLinks = document.querySelectorAll('.navbar-nav .nav-link:not(.dropdown-toggle)');
    var navCollapse = document.getElementById('mainNav');
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (navCollapse.classList.contains('show')) {
                new bootstrap.Collapse(navCollapse, { toggle: true });
            }
        });
    });

    // Back-to-top button visibility
    var backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
    }

});
