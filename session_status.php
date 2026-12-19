
<?php

/*
Because your main pages are .html files, 
we can add one tiny PHP file (session_status.php) 
so script.js can check the login session and inject the top-right controls 
+ popup modal across all pages from one place—just like your footer and social bar.
*/

session_start();
header('Content-Type: application/json');

echo json_encode([
    "logged_in" => isset($_SESSION["user_id"]),
    "full_name" => $_SESSION["full_name"] ?? "",
    "role"      => $_SESSION["role"] ?? "guest"
]);
?>