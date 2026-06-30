<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to the database
$db = mysqli_connect('localhost', 'root', '', 'userdb');
if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Initialize an array to store error messages
$errors = array();

// LOGIN USER
if (isset($_POST['login_user'])) { // Check if the login form was submitted
    // Escape user inputs for security
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // Validation: Check if email and password fields are filled
    if (empty($email)) {
        array_push($errors, "Email is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }

    // Authenticate user only if there are no validation errors
    if (count($errors) == 0) {
        // Query the database for a user with the provided email
        $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $results = mysqli_query($db, $query);
        $user = mysqli_fetch_assoc($results);

        // Check if user exists
        if ($user) {
            // Check if email is verified
            if ($user['verified'] != 1) {
                $_SESSION['login_status'] = "not_verified";
            } elseif (password_verify($password, $user['password'])) {
                $_SESSION['email'] = $email;
                $_SESSION['user_id'] = $user['id']; // <-- Store user ID in session
                $_SESSION['login_status'] = "success";
                header("Location: ../../Consumer/consumer.php"); // <-- Redirect to consumer page
                exit();
            } else {
                $_SESSION['login_status'] = "error";
            }
        } else {
            $_SESSION['login_status'] = "error";    
        }
    }
}
?>

