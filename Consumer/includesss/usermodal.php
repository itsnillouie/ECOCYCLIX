<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['purchase_status'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if ($_SESSION['purchase_status'] == "success"): ?>
        var myModal = new bootstrap.Modal(document.getElementById('purchaseSuccessModal'));
        myModal.show();
    <?php elseif ($_SESSION['purchase_status'] == "insufficient"): ?>
        var myModal = new bootstrap.Modal(document.getElementById('purchaseInsufficientModal'));
        myModal.show();
    <?php endif; ?>
});
</script>
<?php unset($_SESSION['purchase_status']); endif; ?>