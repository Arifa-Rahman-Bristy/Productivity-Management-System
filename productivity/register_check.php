<?php
include "db_conn.php";

if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
    $uname = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users(username, email, password, role) VALUES('$uname', '$email', '$pass', '$role')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php?success=Account Created! Please Login"); 
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: register.php");
    exit();
}
?>