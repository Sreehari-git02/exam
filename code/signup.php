<?php 
session_start();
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
    <title>Sign Up | Innathe Store</title>
    <link rel="stylesheet" href="../style/login.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="brand-logo">INNATHE<span>STORE</span></div>
            <h2>Create Account</h2>
            <p class="subtitle">Join us to shop for the best kits & gear</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert error">
                    <?php 
                        if ($_GET['error'] == "passmiss") echo "Passwords do not match!";
                        if ($_GET['error'] == "taken") echo "Username or Email already taken.";
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['signup']) && $_GET['signup'] == "success"): ?>
                <div class="alert success">
                    Account created! <a href="login.php">Login here</a>
                </div>
            <?php endif; ?>

            <form action="signup_action.php" method="POST">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="fullName" required>
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirmPassword" required>
                </div>

                <button type="submit" name="signupBtn" class="auth-btn">Sign Up</button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Log In</a></p>
            </div>
        </div>
    </div>
</body>
</html>