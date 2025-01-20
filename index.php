<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    // If not logged in, show the "Get Started" button
    $buttonText = "Get Started";
    $buttonLink = "login.php"; // Redirect to login
} else {
    // If logged in, show the user's name and a "Go to Dashboard" button
    $buttonText = "Go to Dashboard";
    $buttonLink = "dashboard.php"; // Redirect to dashboard
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Evolve - Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('assets/images/gym-background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }

        header {
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            text-align: center;
        }

        header .logo img {
            max-width: 200px;
            height: auto;
        }

        nav ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .hero {
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .hero .btn {
            background-color: #ff5722;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.2rem;
        }

        .hero .btn:hover {
            background-color: #e64a19;
        }

        footer {
            text-align: center;
            background: rgba(0, 0, 0, 0.8);
            padding: 10px;
            color: #fff;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="assets/images/logo.png" alt="Gym Evolve Logo">
        </div>
        <nav>
            <ul>
                <li><a href="workout/workout.php">Workouts</a></li>
                <li><a href="diet/plan.php">Diet Plan</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="aboutus.html">About Us</a></li>
                
                <?php if (isset($_SESSION['user'])): ?>
                    <!-- Show Logout link if user is logged in -->
                    <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="hero">
        <h1>Welcome to Gym Evolve</h1>
        <p>Your fitness journey starts here.</p>
        <a href="<?php echo $buttonLink; ?>" class="btn"><?php echo $buttonText; ?></a>
    </main>

    <footer>
        <p>&copy; 2024 Gym Evolve. All rights reserved.</p>
    </footer>
</body>
</html>
