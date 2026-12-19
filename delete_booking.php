<?php
//Handles Delete using prepared statements and redirects back with a confirmation message:

require "auth_check.php";
requireAdmin();
require "db.php";

$type = $_GET["type"] ?? "";
$id   = (int)($_GET["id"] ?? 0);

if (!in_array($type, ["order", "booking"], true) || $id < 1) {
    header("Location: manage_bookings.php?error=invalid_record");
    exit();
}

if ($type === "order") {
    $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE order_id = ?");
} else {
    $stmt = mysqli_prepare($conn, "DELETE FROM bookings WHERE booking_id = ?");
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: manage_bookings.php?msg=deleted");
    exit();
}

mysqli_stmt_close($stmt);
header("Location: manage_bookings.php?error=delete_failed");
exit();
?>