<?php

// Authorization - access control

// Check whether the user is logged in
if (!isset($_SESSION['user'])) {
    // User is not logged in
    // Set error message
    $_SESSION['no-login-message'] = "<div class='error text-red-600'>Please login first to pass the admin panel.</div>";

    // Redirect to login page
    header('Location: ' . SITEURL . 'admin/login.php');
    exit(); // Important: stop script execution after redirect
}
?>