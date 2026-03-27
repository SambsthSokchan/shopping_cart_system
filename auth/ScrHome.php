<?php
    session_start();

    $timeout = 1800; // 30 minutes (extended from 1 minute for easier testing)

    // Check if the session has expired due to inactivity
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        // Session has expired
        session_unset(); // Unset all session variables
        session_destroy(); // Destroy the session
    } 
    else {
         //Update last activity time
        $_SESSION['last_activity'] = time();
        //echo "Session is active.";
    }

 if (!isset($_SESSION["username"])) {
    header('location:/shopping_cart_system/signin.php');
    exit();
 }

    if (isset($_SESSION["username"])) {
        $sessionUserLogin = $_SESSION["username"];
    }
    else if (isset($_COOKIE["username"])) {
        $sessionUserLogin = $_COOKIE["username"];
        // Restore the session from the cookie
        $_SESSION["username"] = $sessionUserLogin;
    }
    else
    {
        header('location:/shopping_cart_system/signin.php');
    }
    // echo 'Welcome: ' . $sessionUserLogin; 
?>
