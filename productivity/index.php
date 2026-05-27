<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Productivity MS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .navbar { background-color: #3474d4 !important; }
        .btn-primary { background-color: #3474d4; border: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Productivity MS</a>
            <div class="ms-auto">
                <a href="login.php" class="btn btn-outline-light me-2 fw-bold">Login</a>
                <a href="register.php" class="btn btn-light fw-bold text-primary">Register</a>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1 class="display-2 fw-bold mb-3">Master Your Day</h1>
            <p class="lead fs-4 mb-5">Track your tasks, set priorities, and achieve your goals with our smart management system.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="register.php" class="btn btn-primary btn-lg px-5 py-3 fw-bold">Get Started For Free</a>
                <a href="login.php" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold">View My Dashboard</a>
            </div>
        </div>
    </div>

</body>
</html>