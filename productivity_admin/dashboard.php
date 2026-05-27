<?php

include 'config/db.php';


$user_query = "SELECT COUNT(*) as total_users FROM users";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
$total_users = $user_data['total_users'] ?? 0;


$task_query = "SELECT COUNT(*) as total_tasks FROM tasks";
$task_result = mysqli_query($conn, $task_query);
$task_data = mysqli_fetch_assoc($task_result);
$total_tasks = $task_data['total_tasks'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        
        <div class="welcome-box">
            <h1>Welcome Back, Admin!</h1>
            <p>Here is what's happening with your productivity management system today.</p>
        </div>
        
        <h2>System Overview</h2>

        <div class="dashboard-grid">
            
            <a href="users.php" style="text-decoration: none; color: inherit;">
                <div class="stat-card" style="border-left-color: #3498db;">
                    <h3>Total Users</h3>
                    <div class="number"><?php echo $total_users; ?></div>
                    <div class="desc">Active accounts registered</div>
                </div>
            </a>

            <a href="tasks.php" style="text-decoration: none; color: inherit;">
                <div class="stat-card" style="border-left-color: #e67e22;">
                    <h3>Total Tasks</h3>
                    <div class="number"><?php echo $total_tasks; ?></div>
                    <div class="desc">Tasks managed by users</div>
                </div>
            </a>

            <div class="stat-card" style="border-left-color: #2ecc71;">
                <h3>System Status</h3>
                <div class="number status-online">ONLINE</div>
                <div class="desc">All database queries running stable</div>
            </div>

        </div>

    </div>

</body>
</html>