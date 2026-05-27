<?php
session_start();
include "db_conn.php";

if (isset($_POST['task_name'])) {
    $task_name = $_POST['task_name'];
    $deadline = $_POST['deadline'];
    $priority = $_POST['priority'];
    $user_email = $_SESSION['email']; 

    $sql = "INSERT INTO tasks (user_email, task_name, deadline, priority) VALUES ('$user_email', '$task_name', '$deadline', '$priority')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>