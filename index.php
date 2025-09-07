<?php
// index.php

// Simple PHP variables
$title = "Welcome to My PHP Page";
$date = date("l, d F Y");
$message = "This is a sample index.php page.";

// Example of conditional logic
$isLoggedIn = false; // change to true to simulate login
$username = "Vishwanath";

// Example of a simple function
function greetUser($name) {
    return "Hello, " . htmlspecialchars($name) . "!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 5px #aaa; }
        h1 { color: #333; }
        p { color: #555; }
        .btn { background: #007BFF; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $title; ?></h1>
        <p>Today is <strong><?php echo $date; ?></strong></p>
        <p><?php echo $message; ?></p>

        <?php if ($isLoggedIn): ?>
            <p><?php echo greetUser($username); ?></p>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <p>You are not logged in.</p>
            <a href="login.php" class="btn">Login</a>
        <?php endif; ?>
    </div>
</body>
</html>
