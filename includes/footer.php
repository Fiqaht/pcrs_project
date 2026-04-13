<?php
/**
 * Footer Component
 * Closes the main content wrapper and renders the page footer.
 * Also loads all required JavaScript files.
 * Include this at the bottom of every page.
 */
?>

<?php if (isset($_SESSION['user_id'])): ?>
</div><!-- /.pcrs-content -->
<?php endif; ?>

<!-- ============================================================
     PAGE FOOTER
     ============================================================ -->
<footer class="pcrs-footer">
    <span>&copy; <?= date('Y') ?> Polytechnic Course Registration System &mdash; All rights reserved.</span>
</footer>

<!-- Bootstrap 5 JS Bundle (includes Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS: sidebar toggle, alerts, etc. -->
<script src="js/app.js"></script>

</body>
</html>
