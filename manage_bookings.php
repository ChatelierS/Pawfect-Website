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
    SELECT bk.booking_id, bk.contact_full_name, bk.email, bk.pet_type, bk.branch_id, b.branch_name, bk.preferred_datetime, bk.message_details, bk.status
    FROM bookings bk
    JOIN branches b ON bk.branch_id = b.branch_id
    ORDER BY bk.created_at DESC
";
$bookings_result = mysqli_query($conn, $bookings_sql);

// Fetch branches for the Edit Modal dropdown
$branches_result = mysqli_query($conn, "SELECT branch_id, branch_name FROM branches ORDER BY branch_name");

//fetch product  list for the Edit Modal dropdown
$products_result = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");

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

        <?php elseif ($msg === "product_added"): ?>
            <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0;">
                Product / service added successfully!
            </div>
        <?php elseif ($msg === "product_updated"): ?>
            <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0;">
                Product / service updated successfully!
            </div>
        <?php elseif ($msg === "product_deleted"): ?>
            <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0;">
            Product / service deleted successfully!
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
                    <td><?php echo htmlspecialchars($row["full_name"]); ?><br><small><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
                            <?php echo htmlspecialchars($row['email']); ?>
                    </a>
                    </small></td>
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
                <th>Message</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($bookings_result) === 0): ?>
                <tr><td colspan="8">No service bookings yet.</td></tr>
              <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($bookings_result)): ?>
                  <?php $badgeClass = "badge-" . strtolower($row["status"]); ?>
                  <tr>
                    <td>#<?php echo (int)$row["booking_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["contact_full_name"]); ?><br><small><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
                    <?php echo htmlspecialchars($row['email']); ?>
                </a>
                </small></td>
                    <td><?php echo htmlspecialchars($row["pet_type"]); ?></td>
                    <td><?php echo htmlspecialchars($row["branch_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["preferred_datetime"]); ?></td>
                    <td>
                        <?php echo !empty($row["message_details"])
                            ? nl2br(htmlspecialchars($row["message_details"]))
                            : "<em>No message</em>"; ?>
                    </td>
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

                    
  <div style="display:flex; justify-content:space-between; align-items:center; width:92%; max-width:1150px; margin-top:32px; gap:16px;">
  <h3 style="margin:0; white-space:nowrap;">Products & Services Catalog</h3>
  <button type="button"
          onclick="openAddProductModal()"
          style="width:auto; margin:0; padding:8px 16px; white-space:nowrap; background:#ee6c4d; color:#fff; border:1px solid #d95a3c; border-radius:6px; font-weight:600; cursor:pointer;">
    + Add Product / Service
  </button>
           
    </div>

    <table class="crud-table catalog-table">
    <thead>
        <tr>
        <th>ID</th>
        <th>Item</th>
        <th>Category</th>
        <th>Brand / Type</th>
        <th>Price (RM)</th>
        <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($products_result) === 0): ?>
        <tr><td colspan="6">No products or services found.</td></tr>
        <?php else: ?>
        <?php while ($p = mysqli_fetch_assoc($products_result)): ?>
            <tr>
            <td>#<?php echo (int)$p["product_id"]; ?></td>
            <td>
                <div style="display:flex; align-items:center; gap:12px;">
                    <img src="<?php echo htmlspecialchars($p["image_path"]); ?>"
                        alt="<?php echo htmlspecialchars($p["title"]); ?>"
                        class="table-thumb"
                        onclick="openImagePreview(this.src, this.alt)">
                    <strong><?php echo htmlspecialchars($p["title"]); ?></strong>
                </div>
            </td>
            <td><?php echo htmlspecialchars($p["category"]); ?></td>
            <td><?php echo htmlspecialchars($p["brand"]); ?></td>
            <td>RM <?php echo number_format((float)$p["price"], 2); ?></td>
            <td>
                <button type="button" class="action-link btn-edit" style="border:none; cursor:pointer;"
                onclick='openEditProductModal(
                    <?php echo (int)$p["product_id"]; ?>,
                    <?php echo json_encode($p["category"]); ?>,
                    <?php echo json_encode($p["title"]); ?>,
                    <?php echo json_encode($p["brand"]); ?>,
                    <?php echo json_encode($p["modal_category"]); ?>,
                    <?php echo json_encode($p["description"]); ?>,
                    <?php echo json_encode((float)$p["price"]); ?>,
                    <?php echo json_encode($p["image_path"]); ?>
                )'>Edit</button>
                <a href="delete_product.php?id=<?php echo (int)$p["product_id"]; ?>"
                class="action-link btn-delete"
                onclick="return confirm('Delete this product/service?');">Delete</a>
            </td>
            </tr>
        <?php endwhile; ?>
        <?php endif; ?>
    </tbody>
    </table>
        
      </main>

      <footer id="site-footer" class="site-footer"></footer>
    </div>
  </div>
  <div id="social-bar" class="social-bar"></div>

 <!-- Edit Popup Modal -->
  <div id="editModal" class="auth-modal-overlay" onclick="if (event.target === this) closeEditModal();">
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

<div id="productAdminModal" class="auth-modal-overlay" onclick="if (event.target === this) closeProductAdminModal();">
  <div class="auth-modal-box">
    <button type="button" class="auth-close-btn" onclick="closeProductAdminModal()">&times;</button>
    <h3 id="prodModalTitle" style="margin-bottom:12px;">Add Product / Service</h3>

    <form action="save_product.php" method="POST" enctype="multipart/form-data">
         <input type="hidden" id="prodId" name="product_id" value="0">
          <input type="hidden" id="prodExistingImg" name="existing_image_path" value="">

      <div class="form-group">
        <label for="prodCategory">Category *</label>
        <select id="prodCategory" name="category" required style="width:100%; padding:9px; border:1px solid #ccc; border-radius:5px;">
          <option value="dog">Dog Supplies</option>
          <option value="cat">Cat Supplies</option>
          <option value="health">Healthcare & Wellness</option>
          <option value="grooming">Grooming Service</option>
        </select>
      </div>

      <div class="form-group">
        <label for="prodTitle">Title *</label>
        <input type="text" id="prodTitle" name="title" required>
      </div>

      <div class="form-group">
        <label for="prodBrand">Brand / Package Label *</label>
        <input type="text" id="prodBrand" name="brand" placeholder="e.g. Brand: ACANA or Service Package" required>
      </div>

      <div class="form-group">
        <label for="prodModalCat">Detail Badge (Optional)</label>
        <input type="text" id="prodModalCat" name="modal_category" placeholder="e.g. Brand: ACANA (Dog Food)">
      </div>

      <div class="form-group">
        <label for="prodPrice">Price (RM) *</label>
        <input type="number" step="0.01" min="0.10" id="prodPrice" name="price" required>
      </div>

      <div class="form-group">
    <label for="prodImgFile">Product / Service Image</label>
    <input type="file" id="prodImgFile" name="image_file" accept="image/*">
    <small id="prodImgHint" style="color:#666; display:block; margin-top:4px;"></small>
  </div>

      <div class="form-group">
        <label for="prodDesc">Description</label>
        <textarea id="prodDesc" name="description" rows="3" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;"></textarea>
      </div>

      <button type="submit" class="submit-btn" style="width:100%; margin-top:8px;">Save Item</button>
    </form>
  </div>
</div>

<!-- Expanded Image Preview Modal -->
<div id="imagePreviewModal" class="auth-modal-overlay" onclick="if (event.target === this) closeImagePreview();">
  <div class="image-preview-box">
    <button type="button" class="auth-close-btn" onclick="closeImagePreview()">&times;</button>
    <img id="previewModalImg" src="" alt="Preview">
    <p id="previewModalCaption" style="margin:10px 0 0; font-weight:600; color:#333;"></p>
  </div>
</div>

<script>
  function openImagePreview(src, title) {
    document.getElementById("previewModalImg").src = src;
    document.getElementById("previewModalCaption").innerText = title;
    document.getElementById("imagePreviewModal").classList.add("open");
  }

  function closeImagePreview() {
    document.getElementById("imagePreviewModal").classList.remove("open");
  }
</script>   

<script>
  function openAddProductModal() {
    document.getElementById("prodModalTitle").innerText = "Add Product / Service";
    document.getElementById("prodId").value = "0";
     document.getElementById("prodExistingImg").value = "";
  document.getElementById("prodImgFile").value = "";
  document.getElementById("prodImgFile").required = true; // required when adding new
  document.getElementById("prodImgHint").innerText = "Upload a JPG, PNG, or WebP image.";
    document.getElementById("prodCategory").value = "dog";
    document.getElementById("prodTitle").value = "";
    document.getElementById("prodBrand").value = "";
    document.getElementById("prodModalCat").value = "";
    document.getElementById("prodPrice").value = "";
    document.getElementById("prodDesc").value = "";
    document.getElementById("productAdminModal").classList.add("open");
  }

  function openEditProductModal(id, category, title, brand, modalCat, desc, price, img) {
    document.getElementById("prodModalTitle").innerText = "Edit Item #" + id;
    document.getElementById("prodId").value = id;
    document.getElementById("prodExistingImg").value = img;
  document.getElementById("prodImgFile").value = "";
  document.getElementById("prodImgFile").required = false; // optional when editing
  document.getElementById("prodImgHint").innerText = "Leave blank to keep current image.";
    document.getElementById("prodCategory").value = category;
    document.getElementById("prodTitle").value = title;
    document.getElementById("prodBrand").value = brand;
    document.getElementById("prodModalCat").value = modalCat;
    document.getElementById("prodDesc").value = desc;
    document.getElementById("prodPrice").value = price;
    document.getElementById("productAdminModal").classList.add("open");
  }

  function closeProductAdminModal() {
    document.getElementById("productAdminModal").classList.remove("open");
  }
</script>


  <script src="header.js"></script>
  <script src="sidebar.js"></script>
  <script src="footer.js"></script>
  <script src="script.js"></script>
</body>
</html>