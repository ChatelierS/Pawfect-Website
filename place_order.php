<?php
require "auth_check.php";
requireLogin();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id      = (int)$_SESSION["user_id"];
    $product_name = trim($_POST["product_name"] ?? "");
    $quantity     = (int)($_POST["quantity"] ?? 1);
    $branch_id    = (int)($_POST["branch_id"] ?? 1);
    $pickup_raw   = trim($_POST["pickup_datetime"] ?? "");
    $notes        = trim($_POST["notes"] ?? "");

    if (empty($product_name) || $quantity < 1 || empty($pickup_raw)) {
        header("Location: products.html?order=invalid");
        exit();
    }

    $pickup_datetime = str_replace("T", " ", $pickup_raw) . ":00";
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, product_name, quantity, branch_id, pickup_datetime, notes) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isiiss", $user_id, $product_name, $quantity, $branch_id, $pickup_datetime, $notes);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: my_bookings.php");
        exit();
    }
    mysqli_stmt_close($stmt);
}

header("Location: products.html?order=failed");
exit();
?>