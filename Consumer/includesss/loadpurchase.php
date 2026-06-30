<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
global $conn;

$uid = $_SESSION['user_id'];

// Check if wallet row exists
$stmt = $conn->prepare("SELECT balance, ecopoints FROM user_wallet WHERE id = ?");
$stmt->bind_param("s", $uid);
$stmt->execute();
$result = $stmt->get_result();
$wallet = $result->fetch_assoc();
$stmt->close();

if (!$wallet) {
    // Insert wallet row if not exists
    $stmt = $conn->prepare("INSERT INTO user_wallet (id, balance, ecopoints) VALUES (?, 0, 0)");
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $stmt->close();
    $wallet = ['balance' => 0, 'ecopoints' => 0];
}

if (isset($_POST['buy_load']) && isset($_POST['load_amount'])) {
    $amount = floatval($_POST['load_amount']);

    // Check balance
    $stmt = $conn->prepare("SELECT balance FROM user_wallet WHERE id = ?");
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $wallet = $result->fetch_assoc();
    $stmt->close();

    if ($wallet && $wallet['balance'] >= $amount) {
        // Deduct from balance, add to eco points
        $stmt = $conn->prepare("UPDATE user_wallet SET balance = balance - ?, ecopoints = ecopoints + ? WHERE id = ?");
        $stmt->bind_param("dds", $amount, $amount, $uid);
        $stmt->execute();
        $stmt->close();
        $_SESSION['purchase_status'] = "success";
        header("Location: consumer.php");
        exit();
    } else {
        $_SESSION['purchase_status'] = "insufficient";
        header("Location: consumer.php");
        exit();
    }
}

// Always fetch the latest wallet info after any operation
$wallet = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT balance, ecopoints FROM user_wallet WHERE id = ?");
    $stmt->bind_param("s", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $wallet = $result->fetch_assoc();
    $stmt->close();
}
?>

<?php echo isset($wallet['ecopoints']) ? number_format($wallet['ecopoints'], 2) : '0.00'; ?>