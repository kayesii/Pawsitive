<?php
session_start();

// Check if the user is logged in
// (We check if 'user_id' exists in the session)
if(isset($_SESSION['user_id'])) {
    // User is logged in -> Go to the User Home Page
    header("Location: user/home.php");
    exit();
} else {
    // User is NOT logged in -> Go to Login Page
    header("Location: login.php");
    exit();
}
?>