<?php 
session_start();
// If user is already logged in, send them to the shop
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Innathe Store</title>
    <link rel="stylesheet" href="../style/login.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="brand-logo">INNATHE<span>STORE</span></div>
            <h2>Welcome Back</h2>
            <p class="subtitle">Login to access your cart and orders</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert error">
                    <?php 
                        if ($_GET['error'] == "nouser") echo "No account found with that email/username.";
                        if ($_GET['error'] == "wrongpass") echo "Incorrect password.";
                    ?>
                </div>
            <?php endif; ?>

            <form action="login_action.php" method="POST">
                <div class="input-group">
                    <label>Username or Email</label>
                    <input type="text" name="userIdentifier" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="auth-btn">Log In</button>
            </form>

            <div class="auth-footer">
                <p>New here? <a href="signup.php">Create an account</a></p>
            </div>
        </div>
    </div>
</body>
</html>