<?php
session_start();
require "db.php";

$user_id      = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$name         = trim($_POST['name'] ?? '');
$email        = trim($_POST['email'] ?? '');
$service_date = str_replace('T', ' ', $_POST['service_date'] ?? '') . ':00';
$branch       = $_POST['branch'] ?? 'selangor';
$pet_type     = $_POST['pet_type'] ?? 'Dog';
$message      = trim($_POST['message'] ?? '');
$interests    = $_POST['interests'] ?? [];

if (empty($name) || empty($email) || empty($_POST['service_date'])) {
    header("Location: contact.html?status=error");
    exit();
}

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

$sql = "INSERT INTO bookings (user_id, contact_full_name, email, preferred_datetime, branch_id, pet_type, message_details)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "isssiss", $user_id, $name, $email, $service_date, $branch_id, $pet_type, $message);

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

    // Ensure the exact service_name exists in the services table
    $add_srv = mysqli_prepare($conn, "INSERT IGNORE INTO services (service_name) VALUES (?)");
    mysqli_stmt_bind_param($add_srv, "s", $service_name);
    mysqli_stmt_execute($add_srv);
    mysqli_stmt_close($add_srv);

    // Now fetch its service_id
    $q = mysqli_prepare($conn, "SELECT service_id FROM services WHERE service_name = ?");
    mysqli_stmt_bind_param($q, "s", $service_name);
    mysqli_stmt_execute($q);
    mysqli_stmt_bind_result($q, $service_id);

    if (mysqli_stmt_fetch($q)) {
        mysqli_stmt_close($q);
        $ins = mysqli_prepare($conn, "INSERT INTO booking_services (booking_id, service_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($ins, "ii", $booking_id, $service_id);
        mysqli_stmt_execute($ins) or die("booking_services error: " . mysqli_error($conn));
        mysqli_stmt_close($ins);
    } else {
        mysqli_stmt_close($q);
    }
}

    mysqli_close($conn); 
	header("Location: contact.html?status=success"); 
	exit(); 
	} else { 
	mysqli_stmt_close($stmt); 
	mysqli_close($conn); 
	header("Location: contact.html?status=error"); 
	exit(); 
	} 
?>

