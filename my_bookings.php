<?php
//Logged-in Users can place a new product order (Create) and view their own order and booking statuses (Read):

require "auth_check.php";
requireLogin();
require "db.php";

$user_id = (int)$_SESSION["user_id"];
$error = "";
$success = "";

// Fetch User's Orders
$order_stmt = mysqli_prepare($conn, "
    SELECT o.order_id, o.product_name, o.quantity, b.branch_name, o.pickup_datetime, o.notes, o.status
    FROM orders o
    JOIN branches b ON o.branch_id = b.branch_id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
mysqli_stmt_bind_param($order_stmt, "i", $user_id);
mysqli_stmt_execute($order_stmt);
$orders_result = mysqli_stmt_get_result($order_stmt);

// Fetch User's Bookings (if submitted while logged in)
$book_stmt = mysqli_prepare($conn, "
    SELECT bk.booking_id, bk.pet_type, b.branch_name, bk.preferred_datetime, bk.status
    FROM bookings bk
    JOIN branches b ON bk.branch_id = b.branch_id
    WHERE bk.user_id = ?
    ORDER BY bk.created_at DESC
");
mysqli_stmt_bind_param($book_stmt, "i", $user_id);
mysqli_stmt_execute($book_stmt);
$bookings_result = mysqli_stmt_get_result($book_stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawfect - My Orders & Bookings</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="site-wrapper">
    <aside id="far-left-tab" class="far-left-tab"></aside>
    <div class="main-page-wrapper">
      <header id="top-header" class="top-header"></header>

      <main class="main-content">

      <!-- 
      (Swap* *images/header.png* *
      for whichever icon or picture you want to display in your* *images/* *folder.*
      -->
        <div class="order-prompt-banner">
        <img src="images/header.png" alt="Order Icon">
        <h1>
        Want to order a product or book a service?
        <a href="products.html">Click here!</a>
        </h1>
        </div>
        

        <h2>My Product Orders</h2>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Branch</th>
                <th>Pickup Date/Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($orders_result) === 0): ?>
                <tr><td colspan="6">You have not placed any orders yet.</td></tr>
              <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($orders_result)): ?>
                  <?php $badgeClass = "badge-" . strtolower($row["status"]); ?>
                  <tr>
                    <td>#<?php echo (int)$row["order_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
                    <td><?php echo (int)$row["quantity"]; ?></td>
                    <td><?php echo htmlspecialchars($row["branch_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["pickup_datetime"]); ?></td>
                    <td><span class="badge <?php echo htmlspecialchars($badgeClass); ?>"><?php echo htmlspecialchars($row["status"]); ?></span></td>
                  </tr>
                <?php endwhile; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <h2>My Service Bookings</h2>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Booking #</th>
                <th>Pet Type</th>
                <th>Branch</th>
                <th>Preferred Date/Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($bookings_result) === 0): ?>
                <tr><td colspan="5">No linked service bookings found.</td></tr>
              <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($bookings_result)): ?>
                  <?php $badgeClass = "badge-" . strtolower($row["status"]); ?>
                  <tr>
                    <td>#<?php echo (int)$row["booking_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["pet_type"]); ?></td>
                    <td><?php echo htmlspecialchars($row["branch_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["preferred_datetime"]); ?></td>
                    <td><span class="badge <?php echo htmlspecialchars($badgeClass); ?>"><?php echo htmlspecialchars($row["status"]); ?></span></td>
                  </tr>
                <?php endwhile; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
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