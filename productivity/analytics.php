<?php
session_start();
include "db_conn.php";


if (!isset($_SESSION['username'])) { 
    header("Location: index.php"); 
    exit(); 
}


$user_email = isset($_SESSION['email']) ? $_SESSION['email'] : '';


$high = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_email='$user_email' AND priority='High'"));
$medium = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_email='$user_email' AND priority='Medium'"));
$low = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_email='$user_email' AND priority='Low'"));


$comp = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_email='$user_email' AND status='Completed'"));
$pend = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_email='$user_email' AND status='Pending'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Advanced Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f4f7f6; }
        .chart-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between mb-4">
            <h2><i class="fas fa-chart-pie me-2"></i> Productivity Analytics</h2>
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="chart-container text-center">
                    <h5>Task Status Distribution</h5>
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="chart-container text-center">
                    <h5>Task Priority Level</h5>
                    <canvas id="priorityChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
      
        new Chart(document.getElementById('statusChart'), {
            type: 'pie',
            data: {
                labels: ['Completed', 'Pending'],
                datasets: [{
                    data: [<?php echo $comp; ?>, <?php echo $pend; ?>],
                    backgroundColor: ['#28a745', '#ffc107']
                }]
            }
        });

      
        new Chart(document.getElementById('priorityChart'), {
            type: 'bar',
            data: {
                labels: ['High', 'Medium', 'Low'],
                datasets: [{
                    label: 'Number of Tasks',
                    data: [<?php echo $high; ?>, <?php echo $medium; ?>, <?php echo $low; ?>],
                    backgroundColor: ['#dc3545', '#17a2b8', '#6c757d']
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    </script>
</body>
</html>