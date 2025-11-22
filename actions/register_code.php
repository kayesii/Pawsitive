<?php
session_start();

// USE THIS LINE INSTEAD:
include(__DIR__ . '/../includes/db.php'); 

// Enable Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['register_btn']))
{
    // Match these with the name="" attributes in signup.php
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']); 
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if($password == $confirm_password)
    {
        // Check if exists
        $check = "SELECT * FROM users WHERE email='$email' OR username='$username'";
        $run_check = mysqli_query($conn, $check);

        if(mysqli_num_rows($run_check) > 0)
        {
            $_SESSION['message'] = "Email or Username already exists";
            header("Location: ../signup.php");
            exit(0);
        }
        else
        {
            // Encrypt Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert using YOUR Database Column Names
            $query = "INSERT INTO users (first_name, last_name, username, email, password, role) 
                      VALUES ('$fname', '$lname', '$username', '$email', '$hashed_password', 'user')";
            
            $query_run = mysqli_query($conn, $query);

            if($query_run)
            {
                $_SESSION['message'] = "Registered Successfully! Please Login.";
                header("Location: ../login.php");
                exit(0);
            }
            else
            {
                $_SESSION['message'] = "Database Error: " . mysqli_error($conn);
                header("Location: ../signup.php");
                exit(0);
            }
        }
    }
    else
    {
        $_SESSION['message'] = "Passwords do not match";
        header("Location: ../signup.php");
        exit(0);
    }
}
?>