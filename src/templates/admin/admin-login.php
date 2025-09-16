<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login - Course Hub</title>
    <link rel="stylesheet" href="../../../public/css/admin-login.css" />

</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php if (!empty($_SESSION['error_message'])): ?>
        <div class="error">
            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>


    <form action="login.php" method="post">
        <div class="textbox">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="textbox">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="actions">
            <label><input type="checkbox" name="remember"> Remember Me</label>
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="btn">Login</button>
        <p class="register-link">No account? <a href="register.php">Register here</a></p>
    </form>
</div>

</body>
</html>
