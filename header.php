<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Assuming this is included after config/database.php in most cases, 
// but for safety we can rely on index.php or others to include config.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I AM FLASH - EV Rental</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/I_AM_FLASH/assets/css/style.css">
</head>
<body class="bg-dark text-white">

    <!-- Page Loader -->
    <div id="loader">
        <div class="spinner"></div>
    </div>

    <script>
        // Fail-safe Loader: Guarantees removal after 1.5s max
        window.onload = function() {
            const loader = document.getElementById('loader');
            if(loader) {
                loader.style.opacity = '0';
                setTimeout(() => { loader.style.display = 'none'; }, 500);
            }
        };
        // Backup safety timer
        setTimeout(() => {
            const loader = document.getElementById('loader');
            if(loader) { loader.style.display = 'none'; }
        }, 1500);
    </script>

<nav class="navbar navbar-expand-lg navbar-dark glass-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/I_AM_FLASH/index.php">
            <i class="fas fa-bolt text-warning"></i> I AM FLASH
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/I_AM_FLASH/index.php#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/I_AM_FLASH/index.php#features">Features</a>
                </li>
                <li class="nav-item">
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
                        <a class="nav-link" href="/I_AM_FLASH/user/vehicles.php">Vehicles</a>
                    <?php else: ?>
                        <a class="nav-link" href="/I_AM_FLASH/index.php#vehicles">Vehicles</a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/I_AM_FLASH/index.php#about">About</a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="/I_AM_FLASH/admin/dashboard.php">Dashboard</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/I_AM_FLASH/user/dashboard.php">My Account</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2" href="/I_AM_FLASH/auth/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/I_AM_FLASH/auth/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary ms-2 text-white" href="/I_AM_FLASH/auth/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
