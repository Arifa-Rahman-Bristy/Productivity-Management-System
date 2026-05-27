<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['email'] ?? ''; 
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';


$sql = "SELECT * FROM tasks WHERE user_email='$user_email'";
if ($filter) {
    $sql .= " AND status='$filter'";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Task History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Task History (<?php echo $filter ? $filter : 'All'; ?>)</h2>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Task Name</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['task_name']; ?></td>
                    <td><?php echo $row['deadline']; ?></td>
                    <td>
                        <span class="badge <?php echo ($row['status']=='Completed') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>