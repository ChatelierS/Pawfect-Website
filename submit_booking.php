<?php
require "db.php";

$name         = $_POST['name'] ?? '';
$email        = $_POST['email'] ?? '';
$service_date = str_replace('T', ' ', $_POST['service_date'] ?? '') . ':00';
$branch       = $_POST['branch'] ?? 'selangor';
$pet_type     = $_POST['pet_type'] ?? 'Dog';
$message      = $_POST['message'] ?? '';
$interests    = $_POST['interests'] ?? [];

$branch_name = ($branch === 'kl') ? 'Kuala Lumpur Main Hub' : 'Selangor Branch (Kajang Hub)';

$stmt = mysqli_prepare($conn, "INSERT IGNORE INTO branches (branch_name) VALUES (?)");
mysqli_stmt_bind_param($stmt, "s", $branch_name);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($conn, "SELECT branch_id FROM branches WHERE branch_name = ?");
mysqli_stmt_bind_param($stmt, "s", $branch_name);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $branch_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$sql = "INSERT INTO bookings (contact_full_name, email, preferred_datetime, branch_id, pet_type, message_details)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssiss", $name, $email, $service_date, $branch_id, $pet_type, $message);

if (mysqli_stmt_execute($stmt)) {
    $booking_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    $service_map = [
        'Food'     => 'Pet Food & Supplies',
        'Grooming' => 'Grooming & Spa'
    ];

    foreach ($interests as $item) {
        if (!isset($service_map[$item])) {
            continue;
        }
        $service_name = $service_map[$item];

        $q = mysqli_prepare($conn, "SELECT service_id FROM services WHERE service_name = ?");
        mysqli_stmt_bind_param($q, "s", $service_name);
        mysqli_stmt_execute($q);
        mysqli_stmt_bind_result($q, $service_id);

        if (mysqli_stmt_fetch($q)) {
            mysqli_stmt_close($q);
            $ins = mysqli_prepare($conn, "INSERT IGNORE INTO booking_services (booking_id, service_id) VALUES (?, ?)");
            mysqli_stmt_bind_param($ins, "ii", $booking_id, $service_id);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);
        } else {
            mysqli_stmt_close($q);
        }
    }

    echo "Booking submitted successfully! ID: " . (int)$booking_id;
} else {
    echo "Submission failed.";
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
<br><a href="contact.html">Back</a>
