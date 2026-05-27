<?php

include 'config/db.php';


$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_tasks = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks"));
$completed_tasks = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE status='Completed'"));
$pending_tasks = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE status='Pending'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h2>Reports & Analytics</h2>
        
        <div class="content-card-box">
            <h3>System Status Summary</h3>
            <p style="margin-bottom: 20px; color: #888;">Live overview of the system's productivity matrix.</p>
            
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Total Count</th>
                        <th>Performance Indicator</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Registered Users</strong></td>
                        <td><?php echo $total_users; ?></td>
                        <td style="color: green;">Active</td>
                    </tr>
                    <tr>
                        <td><strong>Total Created Tasks</strong></td>
                        <td><?php echo $total_tasks; ?></td>
                        <td style="color: blue;">Database Live</td>
                    </tr>
                    <tr>
                        <td><strong>Tasks Successfully Completed</strong></td>
                        <td><?php echo $completed_tasks; ?></td>
                        <td style="color: darkgreen; font-weight: bold;">
                            <?php 
                            echo $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100) : 0; 
                            ?>% Progress
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Tasks Still Pending</strong></td>
                        <td><?php echo $pending_tasks; ?></td>
                        <td style="color: orange;">Action Required</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>