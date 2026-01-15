<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption Center</title>
    <link rel="stylesheet" href="/Pet_Adaption_Project/style.css"> 
    <!-- 
         Updated path to point to /Pet_Adaption_Project/style.css.
         This assumes the project is hosted at http://localhost/Pet_Adaption_Project/
    -->
    <style>
         /* Quick fix for path issues if needed */
    </style>
</head>
<body>

<header>
    <nav>
        <a href="/Pet_Adaption_Project/index.php" class="logo">Pet Adoption <span style="color:var(--secondary-color)">❤</span></a>
        <ul class="nav-links">
            <li><a href="/Pet_Adaption_Project/index.php">Home</a></li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                
                <?php if ($_SESSION['role'] === 'adopter'): ?>
                    <li><a href="/Pet_Adaption_Project/adopter/browse_pets.php">Browse Pets</a></li>
                    <li><a href="/Pet_Adaption_Project/adopter/my_applications.php">My Applications</a></li>
                <?php elseif ($_SESSION['role'] === 'staff'): ?>
                    <li><a href="/Pet_Adaption_Project/staff/dashboard.php">Dashboard</a></li>
                    <li><a href="/Pet_Adaption_Project/staff/applications.php">Applications</a></li>
                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <li><a href="/Pet_Adaption_Project/admin/dashboard.php">Admin Panel</a></li>
                <?php endif; ?>

                <li><a href="/Pet_Adaption_Project/logout.php" class="btn btn-secondary">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
            
            <?php else: ?>
                <li><a href="/Pet_Adaption_Project/login.php">Login</a></li>
                <li><a href="/Pet_Adaption_Project/register.php" class="btn btn-secondary">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<div class="container">
