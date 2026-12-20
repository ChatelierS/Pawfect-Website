<?php
require "auth_check.php";
requireAdmin();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id     = (int)($_POST["product_id"] ?? 0);
    $category       = trim($_POST["category"] ?? "");
    $title          = trim($_POST["title"] ?? "");
    $brand          = trim($_POST["brand"] ?? "");
    $modal_category = trim($_POST["modal_category"] ?? "");
    $description    = trim($_POST["description"] ?? "");
    $price          = (float)($_POST["price"] ?? 0);
    $image_path     = trim($_POST["existing_image_path"] ?? "");

    // Handle uploaded file if one was chosen
if (isset($_FILES["image_file"]) && $_FILES["image_file"]["error"] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION));
    $allowed_ext = ["jpg", "jpeg", "png", "gif", "webp"];

    if (!in_array($ext, $allowed_ext)) {
        header("Location: manage_bookings.php?msg=invalid_image");
        exit();
    }

    // Create a safe, unique filename inside images/
    $clean_name = preg_replace("/[^a-zA-Z0-9_-]/", "_", pathinfo($_FILES["image_file"]["name"], PATHINFO_FILENAME));
    $target_path = "images/" . time() . "_" . $clean_name . "." . $ext;

    if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_path)) {
        $image_path = $target_path;
    } else {
        header("Location: manage_bookings.php?msg=upload_failed");
        exit();
    }
}

    $allowed_cats = ["dog", "cat", "health", "grooming"];
    if (!in_array($category, $allowed_cats) || empty($title) || empty($brand) || $price <= 0 || empty($image_path)) {
        header("Location: manage_bookings.php?msg=invalid_product");
        exit();
    }

    if (empty($modal_category)) {
        $modal_category = ($category === "grooming") ? "Category: Grooming Service" : $brand;
    }

    if ($product_id > 0) {
        // UPDATE existing product/service
        $stmt = mysqli_prepare($conn, "UPDATE products SET category=?, title=?, brand=?, modal_category=?, description=?, price=?, image_path=? WHERE product_id=?");
        mysqli_stmt_bind_param($stmt, "sssssdsi", $category, $title, $brand, $modal_category, $description, $price, $image_path, $product_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: manage_bookings.php?msg=product_updated");
    } else {
        // INSERT new product/service
        $stmt = mysqli_prepare($conn, "INSERT INTO products (category, title, brand, modal_category, description, price, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssds", $category, $title, $brand, $modal_category, $description, $price, $image_path);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: manage_bookings.php?msg=product_added");
    }
    exit();
}

header("Location: manage_bookings.php");
exit();
?>