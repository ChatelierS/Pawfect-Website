<?php
require "db.php";

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY category ASC, title ASC");

$categoryLabels = [
    "dog"      => "Dog Supplies",
    "cat"      => "Cat Supplies",
    "health"   => "Healthcare & Wellness",
    "grooming" => "Grooming Packages"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawfect - Official Price List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      color: #2b2d42;
      background: #f8f9fa;
      margin: 0;
      padding: 24px;
    }
    .sheet {
      max-width: 900px;
      margin: 0 auto;
      background: #ffffff;
      padding: 32px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .top-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }
    .btn {
      padding: 9px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      cursor: pointer;
      border: none;
      font-size: 0.95rem;
    }
    .btn-back {
      background: #e9ecef;
      color: #2b2d42;
    }
    .btn-print {
      background: #ee6c4d;
      color: #ffffff;
    }
    .header-box {
      border-bottom: 2px solid #ee6c4d;
      padding-bottom: 12px;
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
    }
    .header-box h1 {
      margin: 0;
      font-size: 1.6rem;
      color: #2b2d42;
    }
    .header-box p {
      margin: 4px 0 0;
      color: #6c757d;
      font-size: 0.9rem;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #cfd8dc;
      padding: 10px 12px;
      text-align: left;
      font-size: 0.95rem;
    }
    th {
      background: #f4f6f8;
      font-weight: 700;
    }
    .price-col {
      text-align: right;
      white-space: nowrap;
      font-weight: 700;
    }
    @media print {
      body { background: #ffffff; padding: 0; }
      .sheet { box-shadow: none; padding: 0; max-width: 100%; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body>
  <div class="sheet">
    <div class="top-actions no-print">
      <a href="products.html" class="btn btn-back">&larr; Back to Products</a>
      <button type="button" class="btn btn-print" onclick="window.print()">📥 Save as PDF / Print</button>
    </div>

    <div class="header-box">
      <div>
        <h1>Pawfect Pet Supplies &amp; Grooming</h1>
        <p>Official Products &amp; Services Price List</p>
      </div>
      <p>Updated: <?php echo date("d M Y"); ?></p>
    </div>

    <table>
      <thead>
        <tr>
          <th style="width:6%;">No.</th>
          <th style="width:22%;">Category</th>
          <th style="width:36%;">Product / Service</th>
          <th style="width:20%;">Brand / Package</th>
          <th style="width:16%; text-align:right;">Price (RM)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result) === 0): ?>
          <tr><td colspan="5">No products or services available.</td></tr>
        <?php else: ?>
          <?php $no = 1; ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php $catName = $categoryLabels[$row["category"]] ?? ucfirst($row["category"]); ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($catName); ?></td>
              <td><?php echo htmlspecialchars($row["title"]); ?></td>
              <td><?php echo htmlspecialchars($row["brand"]); ?></td>
              <td class="price-col">RM <?php echo number_format((float)$row["price"], 2); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>