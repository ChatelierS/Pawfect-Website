<?php
/*
Only Admin can access this page (requireAdmin()). 
It displays all customer orders and bookings (Read) with Edit and Delete buttons (including a confirmation prompt before deleting):
*/

require "auth_check.php";
requireAdmin();
require "db.php";

$msg = $_GET["msg"] ?? "";
$err = $_GET["error"] ?? "";

// Fetch all orders (added o.branch_id)
$orders_sql = "
    SELECT o.order_id, u.full_name, u.email, o.product_name, o.quantity, o.branch_id, b.branch_name, o.pickup_datetime, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    JOIN branches b ON o.branch_id = b.branch_id
    ORDER BY o.created_at DESC
";
$orders_result = mysqli_query($conn, $orders_sql);

// Fetch all bookings (added bk.branch_id)
$bookings_sql = "
    SELECT bk.booking_id, bk.contact_full_name, bk.email, bk.pet_type, bk.branch_id, b.branch_name, bk.preferred_datetime, bk.status
    FROM bookings bk
    JOIN branches b ON bk.branch_id = b.branch_id
    ORDER BY bk.created_at DESC
";
$bookings_result = mysqli_query($conn, $bookings_sql);

// Fetch branches for the Edit Modal dropdown
$branches_result = mysqli_query($conn, "SELECT branch_id, branch_name FROM branches ORDER BY branch_name");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawfect Admin - Manage Orders & Bookings</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="site-wrapper">
    <aside id="far-left-tab" class="far-left-tab"></aside>
    <div class="main-page-wrapper">
      <header id="top-header" class="top-header"></header>

      <main class="main-content">
        <h2>Admin Dashboard — Manage Orders & Bookings</h2>

        <?php if ($msg === "updated"): ?>
          <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0;">
            Record updated successfully!
          </div>
        <?php elseif ($msg === "deleted"): ?>
          <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0;">
            Record deleted successfully!
          </div>
        <?php endif; ?>

        <?php if ($err): ?>
          <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin:15px 0;">
            Action failed. Please check the selected record and try again.
          </div>
        <?php endif; ?>

        <h3>Customer Product Orders</h3>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Branch</th>
                <th>Pickup Date/Time</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($orders_result) === 0): ?>
                <tr><td colspan="8">No product orders yet.</td></tr>
              <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($orders_result)): ?>
                  <?php $badgeClass = "badge-" . strtolower($row["status"]); ?>
                  <tr>
                    <td>#<?php echo (int)$row["order_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["full_name"]); ?><br><small><?php echo htmlspecialchars($row["email"]); ?></small></td>
                    <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
                    <td><?php echo (int)$row["quantity"]; ?></td>
                    <td><?php echo htmlspecialchars($row["branch_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["pickup_datetime"]); ?></td>
                    <td><span class="badge <?php echo htmlspecialchars($badgeClass); ?>"><?php echo htmlspecialchars($row["status"]); ?></span></td>
                    <td>
                      
                        <button type="button" class="action-link btn-edit" style="border:none; cursor:pointer;"
                        onclick='openEditModal(
                            "order",
                            <?php echo (int)$row["order_id"]; ?>,
                            <?php echo json_encode($row["product_name"]); ?>,
                            <?php echo (int)$row["branch_id"]; ?>,
                            "<?php echo date("Y-m-d\TH:i", strtotime($row["pickup_datetime"])); ?>",
                            <?php echo json_encode($row["status"]); ?>
                        )'>Edit</button>

                      <a href="delete_booking.php?type=order&id=<?php echo (int)$row['order_id']; ?>"
                         class="action-link btn-delete"
                         onclick="return confirm('Are you sure you want to delete Order #<?php echo (int)$row['order_id']; ?>?');">Delete</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <h3>Customer Service Bookings (Contact Form)</h3>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Pet Type</th>
                <th>Branch</th>
                <th>Preferred Date/Time</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($bookings_result) === 0): ?>
                <tr><td colspan="7">No service bookings yet.</td></tr>
              <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($bookings_result)): ?>
                  <?php $badgeClass = "badge-" . strtolower($row["status"]); ?>
                  <tr>
                    <td>#<?php echo (int)$row["booking_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["contact_full_name"]); ?><br><small><?php echo htmlspecialchars($row["email"]); ?></small></td>
                    <td><?php echo htmlspecialchars($row["pet_type"]); ?></td>
                    <td><?php echo htmlspecialchars($row["branch_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["preferred_datetime"]); ?></td>
                    <td><span class="badge <?php echo htmlspecialchars($badgeClass); ?>"><?php echo htmlspecialchars($row["status"]); ?></span></td>
                    <td>
                      
                            <button type="button" class="action-link btn-edit" style="border:none; cursor:pointer;"
                            onclick='openEditModal(
                                "booking",
                                <?php echo (int)$row["booking_id"]; ?>,
                                <?php echo json_encode($row["contact_full_name"]); ?>,
                                <?php echo (int)$row["branch_id"]; ?>,
                                "<?php echo date("Y-m-d\TH:i", strtotime($row["preferred_datetime"])); ?>",
                                <?php echo json_encode($row["status"]); ?>
                            )'>Edit</button>

                      <a href="delete_booking.php?type=booking&id=<?php echo (int)$row['booking_id']; ?>"
                         class="action-link btn-delete"
                         onclick="return confirm('Are you sure you want to delete Booking #<?php echo (int)$row['booking_id']; ?>?');">Delete</a>
                    </td>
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

 <!-- Edit Popup Modal -->
  <div id="editModal" class="auth-modal-overlay">
    <div class="auth-modal-box">
      <button type="button" class="auth-close-btn" onclick="closeEditModal()">&times;</button>
      <h3 id="editModalTitle" style="margin-bottom:8px;">Edit Record</h3>
      <p id="editModalLabel" style="font-size:0.9rem; color:#555; margin-bottom:14px;"></p>

      <form action="edit_booking.php" method="POST">
        <input type="hidden" id="editType" name="type">
        <input type="hidden" id="editId" name="id">

        <div class="form-group">
          <label for="editBranch">Branch *</label>
          <select id="editBranch" name="branch_id" required style="width:100%; padding:9px; border:1px solid #ccc; border-radius:5px;">
            <?php while ($b = mysqli_fetch_assoc($branches_result)): ?>
              <option value="<?php echo (int)$b['branch_id']; ?>">
                <?php echo htmlspecialchars($b['branch_name']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="editDatetime">Date & Time *</label>
          <input type="datetime-local" id="editDatetime" name="datetime" required>
        </div>

        <div class="form-group">
          <label for="editStatus">Status *</label>
          <select id="editStatus" name="status" required style="width:100%; padding:9px; border:1px solid #ccc; border-radius:5px;">
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Declined">Declined</option>
            <option value="Completed">Completed</option>
          </select>
        </div>

        <button type="submit" class="submit-btn" style="width:100%; margin-top:8px;">Save Changes</button>
      </form>
    </div>
  </div>

  <script>
    function openEditModal(type, id, label, branchId, datetimeVal, status) {
      document.getElementById("editModalTitle").innerText = "Edit " + (type === "order" ? "Order" : "Booking") + " #" + id;
      document.getElementById("editModalLabel").innerText = label;
      document.getElementById("editType").value = type;
      document.getElementById("editId").value = id;
      document.getElementById("editBranch").value = branchId;
      document.getElementById("editDatetime").value = datetimeVal;
      document.getElementById("editStatus").value = status;
      document.getElementById("editModal").classList.add("open");
    }

    function closeEditModal() {
      document.getElementById("editModal").classList.remove("open");
    }
  </script>

  <script src="header.js"></script>
  <script src="sidebar.js"></script>
  <script src="footer.js"></script>
  <script src="script.js"></script>
</body>
</html>