<?php
// Start the session to access session variables
session_start();

// Redirect to login page if user is not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Reboot/User/login.php");
    exit(); // Stop further execution
}

// Establish a connection to the MySQL database
$conn = mysqli_connect("localhost", "root", "", "userdb");

// Check if the connection failed and display an error message
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Retrieve the logged-in user's ID from the session
$user_id = $_SESSION['user_id'];

// Query the database for the user's information using their ID
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id' LIMIT 1");

// Fetch the result as an associative array for easy access to user data
$user = mysqli_fetch_assoc($result);

// Fetch wallet info for the logged-in user
$wallet_result = mysqli_query($conn, "SELECT balance, ecopoints FROM user_wallet WHERE id='$user_id' LIMIT 1");
$wallet = mysqli_fetch_assoc($wallet_result);
?>