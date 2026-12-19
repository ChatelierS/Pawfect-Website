<?php

/*
Loads a pre-filled form for the selected order or booking, validates inputs on the server, 
and saves the changes with prepared statements (Update):
*/

require "auth_check.php";
requireAdmin();
require "db.php";

$type = $_GET["type"] ?? $_POST["type"] ?? "";
$id   = (int)($_GET["id"] ?? $_POST["id"] ?? 0);

if (!in_array($type, ["order", "booking"], true) || $id < 1) {
    header("Location: manage_bookings.php?error=invalid_record");
    exit();
}

$error = "";

// Handle Update Submission (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $branch_id = (int)($_POST["branch_id"] ?? 0);
    $dt_raw    = trim($_POST["datetime"] ?? "");
    $status    = $_POST["status"] ?? "";
    $allowed   = ["Pending", "Confirmed", "Declined", "Completed"];

    if ($branch_id < 1 || empty($dt_raw) || !in_array($status, $allowed, true)) {
        $error = "Please provide a valid branch, date/time, and status.";
    } else {
        $datetime = str_replace("T", " ", $dt_raw) . ":00";
        if ($type === "order") {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET branch_id = ?, pickup_datetime = ?, status = ? WHERE order_id = ?");
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE bookings SET branch_id = ?, preferred_datetime = ?, status = ? WHERE booking_id = ?");
        }
        mysqli_stmt_bind_param($stmt, "issi", $branch_id, $datetime, $status, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: manage_bookings.php?msg=updated");
            exit();
        } else {
            $error = "Failed to update record.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch existing record to pre-fill form
if ($type === "order") {
    $stmt = mysqli_prepare($conn, "SELECT product_name AS label, branch_id, pickup_datetime AS dt, status FROM orders WHERE order_id = ?");
} else {
    $stmt = mysqli_prepare($conn, "SELECT contact_full_name AS label, branch_id, preferred_datetime AS dt, status FROM bookings WHERE booking_id = ?");
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$record = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$record) {
    header("Location: manage_bookings.php?error=not_found");
    exit();
}

$branches = mysqli_query($conn, "SELECT branch_id, branch_name FROM branches ORDER BY branch_name");
$formatted_dt = date("Y-m-d\TH:i", strtotime($record["dt"]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawfect Admin - Edit Record</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="site-wrapper">
    <aside id="far-left-tab" class="far-left-tab"></aside>
    <div class="main-page-wrapper">
      <header id="top-header" class="top-header"></header>

      <main class="main-content" style="max-width:600px; margin:20px auto; width:100%;">
        <h2>Edit <?php echo ucfirst($type); ?> #<?php echo $id; ?></h2>
        <p><strong>Item / Customer:</strong> <?php echo htmlspecialchars($record["label"]); ?></p>

        <?php if ($error): ?>
          <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin:15px 0;">
            <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>

        <form action="edit_booking.php" method="POST" class="contact-form">
          <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
          <input type="hidden" name="id" value="<?php echo $id; ?>">

          <div class="form-group" style="margin-bottom:14px;">
            <label for="branch_id">Branch *</label>
            <select id="branch_id" name="branch_id" required>
              <?php while ($b = mysqli_fetch_assoc($branches)): ?>
                <option value="<?php echo (int)$b['branch_id']; ?>" <?php if ((int)$b['branch_id'] === (int)$record['branch_id']) echo 'selected'; ?>>
                  <?php echo htmlspecialchars($b['branch_name']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="form-group" style="margin-bottom:14px;">
            <label for="datetime">Date & Time *</label>
            <input type="datetime-local" id="datetime" name="datetime" value="<?php echo htmlspecialchars($formatted_dt); ?>" required>
          </div>

          <div class="form-group" style="margin-bottom:14px;">
            <label for="status">Status *</label>
            <select id="status" name="status" required>
              <?php foreach (["Pending", "Confirmed", "Declined", "Completed"] as $st): ?>
                <option value="<?php echo $st; ?>" <?php if ($record["status"] === $st) echo "selected"; ?>>
                  <?php echo $st; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" class="submit-btn">Save Changes</button>
          <a href="manage_bookings.php" style="margin-left:12px;">Cancel</a>
        </form>
      </main>

      <footer id="site-footer" class="site-footer"></footer>
    </div>
  </div>
  <div id="social-bar" class="social-bar"></div>
  <script src="header.js"></script>
  <script src="sidebar.js"></script>
  <script src="footer.js"></script>
  <script src="script.js"></script>
</body>
</html>