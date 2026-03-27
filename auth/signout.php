<?php
session_start();
session_unset();
session_destroy();

if (isset($_COOKIE['username'])) {
    unset($_COOKIE['username']); 
    setcookie('username', '', -1, '/'); 
}

// Redirect to signin after logout
header('location:../signin.php');
exit();
?>
