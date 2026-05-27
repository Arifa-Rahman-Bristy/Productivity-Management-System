<?php

include 'config/db.php';


if (isset($_POST['send_feedback'])) {
    $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    if (!empty($user_email) && !empty($message)) {
        
        $insert_query = "INSERT INTO feedback (user_email, message) VALUES ('$user_email', '$message')";
        mysqli_query($conn, $insert_query);
        
        
        header("Location: feedback.php");
        exit();
    }
}


$query = "SELECT * FROM feedback ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Feedback</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h2>User Feedback & Support</h2>
        
        <div class="content-card-box" style="margin-bottom: 30px;">
            <h3 style="margin-bottom: 15px; color: #7f8c8d; font-size: 16px;">Test Feedback Form (Simulating User App)</h3>
            <form action="feedback.php" method="POST" class="category-form" style="flex-direction: column; align-items: flex-start; gap: 10px;">
                <input type="email" name="user_email" class="category-input" placeholder="User Email (e.g., test@gmail.com)" required style="width: 100%; max-width: 400px;">
                <textarea name="message" class="category-input" placeholder="Write a support or feedback message here..." required style="width: 100%; max-width: 400px; height: 100px; resize: none; font-family: inherit;"></textarea>
                <button type="submit" name="send_feedback" class="category-btn">
                    Submit  Feedback
                </button>
            </form>
        </div>

        <div class="content-card-box">
            <h3>Received Messages</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Email</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['user_email']; ?></td>
                        <td><?php echo $row['message']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; color: #888;'>No feedback messages found yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>