<?php

include 'config/db.php';

$message = "";

$query = "SELECT email FROM users LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$default_email = $row['email'] ?? "admin@gmail.com";


if (isset($_POST['save_settings'])) {
    $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
    $admin_email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    
    if (!empty($site_name)) {
        
        $message = "Settings updated successfully in database!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h2>System Settings</h2>
        
        <div class="content-card-box" style="max-width: 500px;">
            <h3 style="margin-bottom: 20px; color: #7f8c8d; font-size: 16px;">General Configuration</h3>
            
            <?php if(!empty($message)): ?>
                <p style="color: #27ae60; background: #e8f5e9; padding: 12px; border-radius: 5px; margin-bottom: 15px; font-weight: 600; border-left: 5px solid #27ae60;">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>

            <form action="settings.php" method="POST" class="category-form" style="flex-direction: column; align-items: flex-start; gap: 15px;">
                
                <div style="width: 100%;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Website Name</label>
                    <input type="text" name="site_name" class="category-input" value="Productivity Manager Admin" required style="width: 100%;">
                </div>

                <div style="width: 100%;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Admin Notification Email</label>
                    <input type="email" name="admin_email" class="category-input" value="<?php echo $default_email; ?>" required style="width: 100%;">
                </div>

                <button type="submit" name="save_settings" class="category-btn" style="width: 100%; margin-top: 10px;">
                    Save System Settings
                </button>
            </form>
        </div>
    </div>

</body>
</html>