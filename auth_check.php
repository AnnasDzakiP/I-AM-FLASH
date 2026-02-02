<?php
// includes/auth_check.php

function checkLogin() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header("Location: /I_AM_FLASH/auth/login.php");
        exit();
    }
}

function checkAdmin() {
    checkLogin();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: /I_AM_FLASH/user/dashboard.php");
        exit();
    }
}

function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: /I_AM_FLASH/admin/dashboard.php");
        } else {
            header("Location: /I_AM_FLASH/user/dashboard.php");
        }
        exit();
    }
}
?>
