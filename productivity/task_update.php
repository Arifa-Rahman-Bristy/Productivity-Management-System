<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'done') {
        
        $sql = "UPDATE tasks SET status='Completed' WHERE id=$id";
    } elseif ($action == 'delete') {
        
        $sql = "DELETE FROM tasks WHERE id=$id";
    }

    
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>