<?php
require "db.php";
header("Content-Type: application/json");

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id ASC");
$items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $items[] = [
        "product_id"     => (int)$row["product_id"],
        "category"       => $row["category"],
        "title"          => $row["title"],
        "brand"          => $row["brand"],
        "modalCategory"  => $row["modal_category"],
        "desc"           => $row["description"],
        "price"          => "RM " . number_format((float)$row["price"], 2),
        "img"            => $row["image_path"]
    ];
}

echo json_encode($items);
?>