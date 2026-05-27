<?php
include 'config/db.php';

if (isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    
    if (!empty($category_name)) {
        $insert_query = "INSERT INTO categories (name) VALUES ('$category_name')";
        mysqli_query($conn, $insert_query);
        header("Location: categories.php");
        exit();
    }
}

$query = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h2>Categories Management</h2>
        
        <div class="content-card-box" style="margin-bottom: 30px;">
            <form action="categories.php" method="POST" style="display: flex; gap: 15px; align-items: center;">
                <input type="text" name="category_name" placeholder="Enter new category name..." required 
                       style="padding: 12px; width: 300px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px;">
                <button type="submit" name="add_category" 
                        style="padding: 12px 24px; background-color: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">
                    + Add Category
                </button>
            </form>
        </div>

        <ul class="category-list">
            <?php 
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
            ?>
                <li><?php echo $row['name']; ?></li>
            <?php 
                } 
            } else {
                echo "<p style='color: #888;'>No categories added yet. Add one above!</p>";
            }
            ?>
        </ul>
    </div>

</body>
</html>