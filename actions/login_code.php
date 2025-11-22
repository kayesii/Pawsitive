<?php
session_start();

// Now that you renamed the file to 'db.php', this will work:
include(__DIR__ . '/../includes/db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['login_btn']))
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if(empty($username) || empty($password)) {
        $_SESSION['message'] = "Please fill in all fields";
        header("Location: ../login.php");
        exit(0);
    }

    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $query_run = mysqli_query($conn, $query);

    if(mysqli_num_rows($query_run) > 0)
    {
        $row = mysqli_fetch_array($query_run);
        
        // Plain text comparison for user 'alexj' (password: 12345)
        if($password == $row['password'])
        {
            $_SESSION['auth'] = true;
            $_SESSION['auth_user'] = [
                'user_id' => $row['id'],
                'user_name' => $row['username'],
                'user_email' => $row['email'],
                'full_name' => $row['first_name'] . ' ' . $row['last_name'],
                'role' => $row['role']
            ];

            $_SESSION['message'] = "Welcome back!";
            header("Location: ../user/home.php");
            exit(0);
        }
        else
        {
            $_SESSION['message'] = "Invalid Password";
            header("Location: ../login.php");
            exit(0);
        }
    }
    else
    {
        $_SESSION['message'] = "Invalid Username";
        header("Location: ../login.php");
        exit(0);
    }
}
else
{
    $_SESSION['message'] = "Access Denied";
    header("Location: ../login.php");
    exit(0);
}
?>