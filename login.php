

<?php
/*
Verifies the email and password against users, saves user_id, full_name, 
and role in $_SESSION, and redirects Admin to manage_bookings.php or Users to my_bookings.php.

admin account:
$email === "admin@pawfect.com" 
$password === "admin123"
*/
session_start();
require "db.php";

$error = "";
if (isset($_GET["error"]) && $_GET["error"] === "login_required") {
    $error = "Please log in first to place an order or view your bookings.";
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    
    if ($email === "admin@pawfect.com" && $password === "admin123") {
     $_SESSION["user_id"]   = 0;
     $_SESSION["full_name"] = "Admin";
      $_SESSION["role"]      = "admin";
      header("Location: manage_bookings.php");
     exit();
    }

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT user_id, full_name, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $user_id, $full_name, $hashed_password, $role);

        if (mysqli_stmt_fetch($stmt) && password_verify($password, $hashed_password)) {
            $_SESSION["user_id"]   = $user_id;
            $_SESSION["full_name"] = $full_name;
            $_SESSION["role"]      = $role;

            mysqli_stmt_close($stmt);
            if ($role === "admin") {
                header("Location: manage_bookings.php");
            } else {
                header("Location: my_bookings.php");
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawfect - Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="site-wrapper">
    <main class="main-content" style="max-width: 500px; margin: 40px auto; width: 100%;">
      <h2>Login to Pawfect</h2>

      <?php if ($error): ?>
        <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin:15px 0;">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" class="contact-form">
        <div class="form-group" style="margin-bottom:14px;">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group" style="margin-bottom:14px;">
          <label for="password">Password *</label>
          <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="submit-btn">Login</button>
        <p style="margin-top:15px; text-align:center;">
          Don't have an account? <a href="register.php">Register here</a> | <a href="index.html">Back to Home</a>
        </p>
      </form>
    </main>
  </div>
</body>
</html>