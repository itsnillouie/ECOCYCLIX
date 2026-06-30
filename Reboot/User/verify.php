<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$connection = mysqli_connect("localhost", "root", "", "userdb");
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = $_GET['token'];
    $email = $_GET['email'];

    // Find user with matching email and token, and not yet verified
    $stmt = $connection->prepare("SELECT id FROM users WHERE email = ? AND verify_token = ? AND verified = 0");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        // Mark user as verified
        $update = $connection->prepare("UPDATE users SET verified = 1, verify_token = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        $update->execute();
        $update->close();

        echo "<h2>Email verified!</h2><p>Your account is now active. You can <a href='login.php'>log in</a>.</p>";
    } else {
        echo "<h2>Invalid or expired verification link.</h2>";
    }
    $stmt->close();
} else {
    echo "<h2>Invalid request.</h2>";
}
?>