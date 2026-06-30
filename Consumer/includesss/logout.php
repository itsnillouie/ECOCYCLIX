<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php"); // Change to your landing page path
exit();
?>