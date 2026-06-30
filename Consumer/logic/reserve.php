<?php
// Enable error logging
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');
error_reporting(E_ALL);

// Start output buffering
ob_start();

// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear any previous output
ob_clean();

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

// Database connection
require_once('../includesss/cDatabase.php');

try {
    // Verify session
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Session expired. Please login again.');
    }

    // Verify POST data
    if (!isset($_POST['slot_id'])) {
        throw new Exception('No slot selected.');
    }

    $userId = $_SESSION['user_id'];
    $slotId = $_POST['slot_id'];

    // Check user's eco points
    $query = "SELECT ecopoints FROM user_wallet WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result || !($wallet = $result->fetch_assoc())) {
        throw new Exception('Could not verify eco points balance.');
    }

    if ($wallet['ecopoints'] < 1) {
        throw new Exception('Insufficient eco points.');
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Update wallet
        $updateWallet = "UPDATE user_wallet SET ecopoints = ecopoints - 1 WHERE id = ?";
        $stmt = $conn->prepare($updateWallet);
        $stmt->bind_param('i', $userId);
        if (!$stmt->execute()) {
            throw new Exception('Failed to update eco points.');
        }

        // Update slot status
        $updateSlot = "UPDATE slots SET status = 'Pending' WHERE slot_id = ?";
        $stmt = $conn->prepare($updateSlot);
        $stmt->bind_param('s', $slotId);
        if (!$stmt->execute()) {
            throw new Exception('Failed to reserve slot.');
        }

        // Commit transaction
        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Slot reserved successfully'
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }

} catch (Exception $e) {
    error_log("Reserve error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
