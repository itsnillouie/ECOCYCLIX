<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($_SESSION["login_status"])): ?>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    <?php if ($_SESSION["login_status"] == "success"): ?>
      var modal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
      modal.show();
      setTimeout(function() {
        window.location.href = "";
      }, 2500); // Redirect after 2.5 seconds
    <?php elseif ($_SESSION["login_status"] == "error"): ?>
      var modal = new bootstrap.Modal(document.getElementById('loginErrorModal'));
      modal.show();
    <?php elseif ($_SESSION["login_status"] == "not_verified"): ?>
      var modal = new bootstrap.Modal(document.getElementById('loginNotVerifiedModal'));
      modal.show();
    <?php endif; ?>
  });
</script>
<?php 
  unset($_SESSION["login_status"]); 
endif; 
?>

<div class="modal fade" id="loginSuccessModal" ...> ... </div>
<div class="modal fade" id="loginErrorModal" ...> ... </div>
<div class="modal fade" id="loginNotVerifiedModal" ...> ... </div>
