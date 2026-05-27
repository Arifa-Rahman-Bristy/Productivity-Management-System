<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Productivity Management System</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        h2 { color: #3f51b5; margin-bottom: 20px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #3f51b5; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #303f9f; }
        .footer-text { margin-top: 15px; font-size: 14px; color: #666; }
        .error-msg { color: red; font-size: 13px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Productivity MS</h2>
        
        <?php if(isset($_GET['error'])) { ?>
            <div class="error-msg"><?php echo $_GET['error']; ?></div>
        <?php } ?>

        <form action="login_check.php" method="POST" autocomplete="off">
            <input type="email" name="email" placeholder="Email Address" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
            
            <select name="role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit">Login</button>
        </form>
        <div class="footer-text">
            Don't have an account? <a href="register.php" style="color: #3f51b5; text-decoration: none;">Register here</a>
        </div>
    </div>
</body>
</html>