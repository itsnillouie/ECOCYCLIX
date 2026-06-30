<?php
session_start();
session_unset();
session_destroy();
header("Location: ../Reboot/index.php"); // Redirect to your landing page
exit();
?>