
<?php
/*
Validates inputs on the server 
(required fields, valid email format, password length, matching passwords), 
hashes the password with password_hash(), 
and inserts a new 'user' into users using a prepared statement.
*/

session_start();
require "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $password  = $_POST["password"] ?? "";
    $confirm   = $_POST["confirm_password"] ?? "";

    // Server-side validation
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "This email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $full_name, $email, $hashed, $role);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registration successful! You can now log in.";
            } else {
                $error = "Registration failed. Please try again.";
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawfect - Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="site-wrapper">
    <main class="main-content" style="max-width: 500px; margin: 40px auto; width: 100%;">
      <h2>Create an Account</h2>

      <?php if ($error): ?>
        <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin:15px 0;">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0;">
          <?php echo htmlspecialchars($success); ?> <a href="login.php">Go to Login</a>
        </div>
      <?php endif; ?>

      <form action="register.php" method="POST" class="contact-form">
        <div class="form-group" style="margin-bottom:14px;">
          <label for="full_name">Full Name *</label>
          <input type="text" id="full_name" name="full_name" required>
        </div>
        <div class="form-group" style="margin-bottom:14px;">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group" style="margin-bottom:14px;">
          <label for="password">Password (min 6 chars) *</label>
          <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group" style="margin-bottom:14px;">
          <label for="confirm_password">Confirm Password *</label>
          <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="submit-btn">Register</button>
        <p style="margin-top:15px; text-align:center;">
          Already have an account? <a href="login.php">Login here</a> | <a href="index.html">Back to Home</a>
        </p>
      </form>
    </main>
  </div>
</body>
</html>