<?php
include "db_conn.php";
$user_email = $_SESSION['email'];

$total_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM tasks WHERE user_email='$user_email'");
$total_tasks = mysqli_fetch_assoc($total_res)['c'];

$comp_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM tasks WHERE user_email='$user_email' AND status='Completed'");
$completed_tasks = mysqli_fetch_assoc($comp_res)['c'];

$pending_tasks = $total_tasks - $completed_tasks;

$high_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM tasks WHERE user_email='$user_email' AND priority='High'");
$high_priority = mysqli_fetch_assoc($high_res)['c'];

$progress = ($total_tasks > 0) ? round(($completed_tasks / $total_tasks) * 100) : 0;

$recent_tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE user_email='$user_email' ORDER BY id DESC LIMIT 5");
?>