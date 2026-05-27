<!DOCTYPE html>
<html>
<head>
    <title>Register - Productivity Management System</title>
    <style>
        body { font-family: Arial; background: #f4f7fe; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;}
        .box { background: white; padding: 20px; border-radius: 10px; width: 350px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center;}
        input, select, button { width: 100%; padding: 12px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box;}
        button { background: #3f51b5; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #2c3e50; }
        a { text-decoration: none; color: #3f51b5; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Register</h2>
        <form action="register_check.php" method="POST">
            <input type="text" name="username" placeholder="Full Name" required>
            
            <input type="email" name="email" placeholder="Email" required>
            
            <input type="password" name="password" placeholder="Password" required>
            
            <select name="role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            
            <button type="submit">Register</button>
        </form>
        <br>
        <a href="index.php">Already have an account? Login</a>
    </div>
</body>
</html>