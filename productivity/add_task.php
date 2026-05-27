<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="card mx-auto p-4 shadow-sm" style="max-width: 500px; border-radius: 15px;">
        <h3 class="text-primary mb-4">Add New Task</h3>
        <form action="task_save.php" method="POST">
            <label class="form-label">Task Name</label>
            <input type="text" name="task_name" class="form-control mb-3" placeholder="e.g. Design Dashboard" required>
            
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control mb-3" required>

            <label class="form-label">Category</label>
            <select name="category" class="form-select mb-3">
                <option value="Homework">Homework</option>
                <option value="Assignment">Assignment</option>
                <option value="Lab Report">Lab Report</option>
                <option value="Project">Project</option>
                <option value="Personal">Personal</option>
                <option value="Others" selected>Others</option>
            </select>
            
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select mb-4">
                <option value="Low">Low</option>
                <option value="Medium" selected>Medium</option>
                <option value="High">High</option>
            </select>
            
            <button class="btn btn-primary w-100 mb-2">Save Task</button>
            <a href="dashboard.php" class="btn btn-outline-secondary w-100">Cancel</a>
        </form>
    </div>
</body>
</html>