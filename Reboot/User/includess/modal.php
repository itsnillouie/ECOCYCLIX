<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["modal_status"])) {
    echo '<script>
      document.addEventListener("DOMContentLoaded", function() {';
    switch ($_SESSION["modal_status"]) {
        case "success":
            echo 'var myModal = new bootstrap.Modal(document.getElementById("registerVerifyEmailModal")); myModal.show();';
            break;
        case "duplicate":
            echo 'var myModal = new bootstrap.Modal(document.getElementById("registerDuplicateModal")); myModal.show();';
            break;
        case "duplicate_id":
            echo 'var myModal = new bootstrap.Modal(document.getElementById("registerDuplicateIdModal")); myModal.show();';
            break;
        case "mismatch":
            echo 'var myModal = new bootstrap.Modal(document.getElementById("registerMismatchModal")); myModal.show();';
            break;
        default:
            echo 'var myModal = new bootstrap.Modal(document.getElementById("registerPwInvalidModal")); myModal.show();';
    }
    echo '});
    </script>';
    unset($_SESSION["modal_status"]);
}
?>