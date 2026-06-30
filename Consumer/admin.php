<?php
include('includesss/cDatabase.php');
global $conn;

// Handle manual top-up form submission
if (isset($_POST['manual_topup_submit']) && isset($_POST['manual_topup_user_id']) && isset($_POST['manual_topup_amount'])) {
    $uid = $_POST['manual_topup_user_id'];
    $amount = floatval($_POST['manual_topup_amount']);
    if ($amount > 0) {
        // Check if user_wallet row exists
        $stmt = $conn->prepare("SELECT id FROM user_wallet WHERE id = ?");
        $stmt->bind_param("s", $uid);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 0) {
            // Insert new wallet row
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO user_wallet (id, balance, ecopoints) VALUES (?, ?, 0)");
            $stmt->bind_param("sd", $uid, $amount);
            $stmt->execute();
        } else {
            // Update existing wallet row
            $stmt->close();
            $stmt = $conn->prepare("UPDATE user_wallet SET balance = balance + ? WHERE id = ?");
            $stmt->bind_param("ds", $amount, $uid);
            $stmt->execute();
        }
        $stmt->close();
        echo '<div class="alert alert-success text-center">Manual top up successful!</div>';
    }
    header("Location: admin.php?success=1");
    exit();
}

// Handle conversion form submission
if (isset($_POST['convert_submit']) && isset($_POST['convert_user_id']) && isset($_POST['convert_amount'])) {
    $uid = $_POST['convert_user_id'];
    $amount = floatval($_POST['convert_amount']);
    if ($amount > 0) {
        // Check if user has enough balance
        $stmt = $conn->prepare("SELECT balance FROM user_wallet WHERE id = ?");
        $stmt->bind_param("s", $uid); // Use "s" for string id
        $stmt->execute();
        $result = $stmt->get_result();
        $wallet = $result->fetch_assoc();
        $stmt->close();

        if ($wallet && $wallet['balance'] >= $amount) {
            // Deduct from balance, add to ecopoints
            $stmt = $conn->prepare("UPDATE user_wallet SET balance = balance - ?, ecopoints = ecopoints + ? WHERE id = ?");
            $stmt->bind_param("dds", $amount, $amount, $uid); // "d" for amounts, "s" for id
            $stmt->execute();
            $stmt->close();
            echo '<div class="alert alert-success text-center">Converted to Eco Points successfully!</div>';
        } else {
            echo '<div class="alert alert-danger text-center">Insufficient balance to convert.</div>';
        }
    }
}

// Approve or reject logic for top-up requests
if (isset($_GET['action']) && isset($_GET['id'])) {
    $request_id = intval($_GET['id']);
    $action = $_GET['action'];

    // Get the request details
    $stmt = $conn->prepare("SELECT * FROM topup_requests WHERE id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $request = $result->fetch_assoc();
    $stmt->close();

    if ($request && $request['status'] == 'pending') {
        if ($action == 'approve') {
            // Update user_wallet balance and ecopoints
            $stmt = $conn->prepare("UPDATE user_wallet SET balance = balance + ?, ecopoints = ecopoints + ? WHERE id = ?");
            $stmt->bind_param("dds", $request['amount'], $request['amount'], $request['id']);
            $stmt->execute();
            $stmt->close();

            // Mark request as approved
            $stmt = $conn->prepare("UPDATE topup_requests SET status = 'approved' WHERE id = ?");
            $stmt->bind_param("i", $request_id);
            $stmt->execute();
            $stmt->close();
        } elseif ($action == 'reject') {
            // Mark request as rejected
            $stmt = $conn->prepare("UPDATE topup_requests SET status = 'rejected' WHERE id = ?");
            $stmt->bind_param("i", $request_id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// Fetch all top-up requests
$result = $conn->query("SELECT tr.*, u.fullname 
    FROM topup_requests tr 
    LEFT JOIN users u ON tr.user_id = u.id 
    ORDER BY tr.requested_at DESC");

// Fetch all users for manual top-up
$users_result = $conn->query("
    SELECT u.id, u.fullname, w.balance, w.ecopoints
    FROM users u
    LEFT JOIN user_wallet w ON u.id = w.id
");

// Handle buy load form submission
if (isset($_POST['buy_load']) && isset($_POST['load_amount'])) {
    $uid = $_SESSION['user_id']; // or however you store the logged-in user id
    $amount = floatval($_POST['load_amount']);

    // Check balance
    $stmt = $conn->prepare("SELECT balance FROM user_wallet WHERE id = ?");
    $stmt->bind_param("s", $uid); // Use "s" for string id
    $stmt->execute();
    $result = $stmt->get_result();
    $wallet = $result->fetch_assoc();
    $stmt->close();

    if ($wallet && $wallet['balance'] >= $amount) {
        // Deduct from balance, add to ecopoints
        $stmt = $conn->prepare("UPDATE user_wallet SET balance = balance - ?, ecopoints = ecopoints + ? WHERE id = ?");
        $stmt->bind_param("dds", $amount, $amount, $uid); // "d" for amounts, "s" for id
        $stmt->execute();
        $stmt->close();
        echo '<div class="alert alert-success text-center">Load purchased and Eco Points credited!</div>';
    } else {
        echo '<div class="alert alert-danger text-center">Insufficient balance.</div>';
    }
    header("Location: admin.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Top Up Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mt-5">ECOCYCLIX TOP UP</h2>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success text-center">Manual top up successful!</div>
    <?php endif; ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Current Balance</th>
                <th>Eco Points</th>
                <th></th> <!-- Empty header for the button -->
            </tr>
        </thead>
        <tbody>
        <?php while($user = $users_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id']); ?></td>
                <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                <td>₱<?php echo number_format($user['balance'], 2); ?></td>
                <td><?php echo number_format($user['ecopoints'], 2); ?></td>
                <td>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#manualTopUpModal"
                        data-userid="<?php echo $user['id']; ?>"
                        data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>">
                        Manual Top Up
                    </button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Manual Top Up Modal -->
<div class="modal fade" id="manualTopUpModal" tabindex="-1" aria-labelledby="manualTopUpModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
    <div class="modal-content">
      <form method="post" action="">
        <div class="modal-header">
          <h5 class="modal-title" id="manualTopUpModalLabel">Top Up</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="manual_topup_user_id" id="manual_topup_user_id">
          <div class="mb-3">
            <label for="manual_topup_fullname" class="form-label">User</label>
            <input type="text" class="form-control" id="manual_topup_fullname" disabled>
          </div>
          <div class="mb-3">
            <label for="manual_topup_amount" class="form-label">Amount (₱)</label>
            <input type="number" min="1" class="form-control" name="manual_topup_amount" id="manual_topup_amount" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="manual_topup_submit" class="btn btn-primary">Top Up</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
var manualTopUpModal = document.getElementById('manualTopUpModal');
manualTopUpModal.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget;
  var userId = button.getAttribute('data-userid');
  var fullname = button.getAttribute('data-fullname');
  document.getElementById('manual_topup_user_id').value = userId;
  document.getElementById('manual_topup_fullname').value = fullname;
});

var convertModal = document.getElementById('convertModal');
if (convertModal) {
  convertModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var userId = button.getAttribute('data-userid');
    document.getElementById('convert_user_id').value = userId;
  });
}
</script>
</body>
</html>