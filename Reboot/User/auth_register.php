<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Load Composer's autoloader for PHPMailer and other dependencies
require __DIR__ . '/../../vendor/autoload.php'; // Go up two directories to PROJECT/vendor

// Connect to MySQL database (host, username, password, database name)
$connection = mysqli_connect("localhost", "root", "", "userdb");

// If connection fails, stop execution and show error
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// --- Email sending function ---
function sendemail_verify($fullname, $email, $verify_token) {
    $verify_link = "http://localhost/ECOCYCLIX/Reboot/User/verify.php?token=$verify_token&email=" . urlencode($email);
    $subject = "Verify your email address";
    $message = "Hi $fullname,\n\nPlease click the link below to verify your email address:\n$verify_link\n\nIf you did not register, please ignore this email.";

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'ecocylix2025@gmail.com';
    $mail->Password   = 'guux bubj lmpk ukur'; // Use your Gmail App Password here
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('ecocylix2025@gmail.com', 'Ecocylix Support');
    $mail->addAddress($email, $fullname);

    $mail->isHTML(false);
    $mail->Subject = $subject;
    $mail->Body    = $message;

    if ($mail->send()) {
        return true;
    } else {
        echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }
}

// ====================== REGISTRATION PROCESS ======================
if (isset($_POST["registerbtn"])) {  // Check if the registration form was submitted

    // Collect form input values from POST request
    $fullname     = $_POST['fullname'];
    $id =  $_POST['id'];
    $phonenumber  = $_POST['phonenumber'];
    $email        = $_POST['registerEmail'];
    $password     = $_POST['registerPassword'];
    $cpassword    = $_POST['confirmPassword'];

    // ---- Step 1: Password validation ----
    // Password must be at least 8 characters and contain a number
    if (strlen($password) < 8 || !preg_match('/\d/', $password)) {
        $_SESSION["modal_status"] = "pw_invalid";
        header("Location: register.php");
        exit();
    }

    // ---- Step 2: Confirm password check ----
    if ($password !== $cpassword) {
        $_SESSION["modal_status"] = "mismatch";
        header("Location: register.php");
        exit();
    }

    // ---- Step 3: Check if email already exists ----
    $stmt = $connection->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Email already registered
        $_SESSION["modal_status"] = "duplicate";
        $stmt->close();
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // ---- Step 3b: Check if ID already exists ----
    $stmt = $connection->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // ID already registered
        $_SESSION["modal_status"] = "duplicate_id";
        $stmt->close();
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // ---- Step 4: Register user and send verification email ----
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Securely hash the password
    $verify_token = bin2hex(random_bytes(16)); // Generate a random verification token

    // Insert new user into the database
    $stmt = $connection->prepare("INSERT INTO users (fullname, id, phonenumber, email, password, verify_token) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $fullname, $id, $phonenumber, $email, $hashed_password, $verify_token);

    if ($stmt->execute()) {
        if (sendemail_verify($fullname, $email, $verify_token)) {
            $_SESSION["modal_status"] = "success";
        } else {
            $_SESSION["modal_status"] = "error";
        }
    } else {
        $_SESSION["modal_status"] = "error";
    }
    $stmt->close();

    // Redirect back to registration page with status
    header("Location: register.php");
    exit();
}
?>