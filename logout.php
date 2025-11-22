<?php
session_start();

// 1. Clear all session variables
if(isset($_SESSION['auth'])) {
    unset($_SESSION['auth']);
    unset($_SESSION['auth_user']);
}

// 2. Destroy the session completely
session_destroy();

// 3. Start a new session just to show the "Logged out" message
session_start();
$_SESSION['message'] = "You have logged out successfully";

// 4. REDIRECT USER TO LOGIN PAGE
header("Location: login.php");
exit(0);
?>