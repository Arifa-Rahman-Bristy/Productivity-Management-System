<?php
session_start();
include "db_conn.php";

if (isset($_POST['task_name'])) {
    $task_name = $_POST['task_name'];
    $deadline = $_POST['deadline'];
    $priority = $_POST['priority'];
    
    
    $category = $_POST['category']; 
    
    
    $user_email = $_SESSION['email']; 

    
    $sql = "INSERT INTO tasks (user_email, task_name, deadline, priority, category, status) 
            VALUES ('$user_email', '$task_name', '$deadline', '$priority', '$category', 'Pending')";
    
    if (mysqli_query($conn, $sql)) {
        
        header("Location: dashboard.php?success=Task Added");
        exit();
    } else {
      
        echo "Error: " . mysqli_error($conn);
    }
}
?>