/**
 * PCRS — Main Application JavaScript
 * Handles: sidebar toggle, alert auto-dismiss, UI interactions
 */

document.addEventListener('DOMContentLoaded', function () {

    // ----------------------------------------------------------
    // SIDEBAR TOGGLE
    // Clicking the hamburger button collapses/expands the sidebar
    // ----------------------------------------------------------
    const toggleBtn = document.getElementById('sidebarToggle');
    const body      = document.body;

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            // On mobile: toggle 'sidebar-open', on desktop: toggle 'sidebar-collapsed'
            if (window.innerWidth <= 768) {
                body.classList.toggle('sidebar-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
            }
        });
    }

    // Close sidebar when clicking outside of it on mobile
    document.addEventListener('click', function (e) {
        const sidebar   = document.getElementById('pcrs-sidebar');
        const isToggle  = toggleBtn && toggleBtn.contains(e.target);
        const isSidebar = sidebar && sidebar.contains(e.target);

        if (!isToggle && !isSidebar && window.innerWidth <= 768) {
            body.classList.remove('sidebar-open');
        }
    });

    // ----------------------------------------------------------
    // AUTO-DISMISS ALERTS
    // Alerts (success/error messages) fade out after 4 seconds
    // ----------------------------------------------------------
    const alerts = document.querySelectorAll('.pcrs-alert[data-auto-dismiss]');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity    = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });

    // ----------------------------------------------------------
    // CONFIRM DELETE
    // Attach a confirmation prompt to all delete buttons/forms
    // ----------------------------------------------------------
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const message = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(message)) {
                e.preventDefault(); // Cancel if user clicks "Cancel"
            }
        });
    });

});
