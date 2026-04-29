<?php
// index.php - Entry point, redirect to login or dashboard
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: login.php');
}
exit();
