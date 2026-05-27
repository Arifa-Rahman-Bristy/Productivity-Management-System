<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db_logic.php"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Productivity MS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="sidebar shadow">
        <div class="brand-name">Productivity MS</div>
        <a href="dashboard.php"><i class="fas fa-th-large me-2"></i> Dashboard</a>
        <a href="add_task.php"><i class="fas fa-plus-circle me-2"></i> Add Task</a>
        <a href="task_history.php"><i class="fas fa-list me-2"></i> Task List</a>
        <a href="analytics.php"><i class="fas fa-chart-pie me-2"></i> Statistics</a>
        <div style="margin-top: 200px;">
            <a href="logout.php" class="text-warning"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Welcome back, <?php echo $_SESSION['username']; ?>! 👋</h2>
                
                <?php if($pending_tasks > 0): ?>
                    <div class="reminder-box mt-2">
                        <span class="text-warning fw-bold">Reminder:</span> You have <?php echo $pending_tasks; ?> incomplete tasks. Try to finish them soon!
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-muted fw-bold"><?php echo date("d F Y"); ?></div>
        </div>

        <div class="row g-4 mb-5 text-center">
            <div class="col-md-3">
                <div class="stat-card" style="border-color: #3474d4;">
                    <small>Total Tasks</small>
                    <h2 style="color: #3474d4;"><?php echo $total_tasks; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-color: #28a745;">
                    <small>Completed</small>
                    <h2 style="color: #28a745;"><?php echo $completed_tasks; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-color: #ffc107;">
                    <small>Pending</small>
                    <h2 style="color: #ffc107;"><?php echo $pending_tasks; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-color: #dc3545;">
                    <small>High Priority</small>
                    <h2 style="color: #dc3545;"><?php echo $high_priority; ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="progress-container h-100">
                    <h5 class="mb-4 fw-bold">Task Progress</h5>
                    <h1 class="display-3 fw-bold text-primary" style="margin-top: 30px;"><?php echo $progress; ?>%</h1>
                    <div class="progress mt-4" style="height: 12px; border-radius: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: <?php echo $progress; ?>%"></div>
                    </div>
                    <p class="mt-5 text-muted">Keep going! You're doing great. ✨</p>
                </div>
            </div>

            <div class="col-md-8">
                <div class="task-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold">Recent Tasks</h5>
                        <a href="task_history.php" class="btn btn-sm btn-light border fw-bold text-muted">View All</a>
                    </div>
                    <table class="table table-borderless align-middle">
                        <thead class="text-muted">
                            <tr>
                                <th>Task</th>
                                <th>Category</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($recent_tasks)): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $row['task_name']; ?></td>
                                <td><span class="badge bg-light text-primary border"><?php echo $row['category']; ?></span></td>
                                <td class="text-muted"><?php echo $row['deadline']; ?></td>
                                <td>
                                    <?php if($row['status'] == 'Completed'): ?>
                                        <span class="badge bg-success-subtle text-success badge-custom" style="padding: 5px 10px; border-radius: 5px; background-color: #d1e7dd;">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning badge-custom" style="padding: 5px 10px; border-radius: 5px; background-color: #fff3cd;">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['status'] != 'Completed'): ?>
                                        <a href="task_update.php?id=<?php echo $row['id']; ?>&action=done" class="btn btn-success btn-sm px-3 rounded-pill" style="font-size: 11px; text-decoration: none;">Done</a>
                                    <?php endif; ?>
                                    
                                    <a href="task_update.php?id=<?php echo $row['id']; ?>&action=delete" onclick="return confirm('Are you sure you want to delete this task?')" style="text-decoration: none;">
                                        <i class="fas fa-minus-circle text-danger ms-2"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>