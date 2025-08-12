<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<link rel="stylesheet" href="style.css">
<body>
<div class="form-box">
    <h2 class="form-title">Login</h2>

    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <button type="submit">Login</button>
    </form>

    <p class="register-link">No account? <a href="register.php">Register</a></p>
</div>

    <?php if (isset($error)) echo "<p>$error</p>"; ?>
    <p>No account? <a href="register.php">Register</a></p>
</body>
</html>
