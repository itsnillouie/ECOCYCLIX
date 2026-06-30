<?php
session_start();
include_once '../includesss/cDatabase.php';
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

$userId = $_SESSION['user_id'];

// Validate POST data
if (!isset($_POST['slot_id']) || !isset($_POST['duration'])) {
    echo json_encode(['success' => false, 'message' => 'Missing slot or duration.']);
    exit;
}

$slotId = $_POST['slot_id'];
$duration = intval($_POST['duration']);

// Check user eco points
$query = "SELECT ecopoints FROM wallet WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($ecopoints);
$stmt->fetch();
$stmt->close();

if ($ecopoints < 1) {
    echo json_encode(['success' => false, 'message' => 'Insufficient eco points.']);
    exit;
}

// Deduct 1 eco point
$update = "UPDATE wallet SET ecopoints = ecopoints - 1 WHERE user_id = ?";
$stmt = $conn->prepare($update);
$stmt->bind_param('i', $userId);

if ($stmt->execute()) {
    // Update slot status to 'Booked' and set duration
    $updateSlot = "UPDATE slots SET status = 'Booked', duration = ? WHERE id = ?";
    $stmt2 = $conn->prepare($updateSlot);
    $stmt2->bind_param('ii', $duration, $slotId);
    if ($stmt2->execute()) {
        echo json_encode(['success' => true, 'message' => 'Booking successful. 1 eco point deducted.']);
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Slot booked successfully!',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update slot status.']);
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error booking slot.',
                confirmButtonText: 'OK'
            });
        </script>";
    }
    $stmt2->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to deduct eco point.']);
}
$stmt->close();
$conn->close();
?>