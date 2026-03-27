<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include ('../config/conDB.php');
    
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the username from the form
        $username = isset($_POST["txtUName"]) ? $_POST["txtUName"] : '';
        $userpw = isset($_POST["txtPw"]) ? $_POST["txtPw"] : '';
     } else {
         die("Please submit the form from the signup page.");
     }

     // Make sure fields aren't completely empty
     if(trim($username) == "" || trim($userpw) == "") {
         die("<h3>Error!</h3><p>Username and Password cannot be empty.</p><a href='../signup.php'>Go Back</a>");
     }

    // Insert user into database
    // Note: In real production, this should use prepared statements and mapped hashed passwords.
    // Kept simple here to match the teacher's exact coding style constraint.
    $queryInsert = "INSERT INTO tblUsers (uName, pWord) VALUES ('$username', '$userpw')";
    
    $rw = mysqli_query($dbCon, $queryInsert);

    // Check if the query failed
    if (!$rw) {
        die("<h3>Database Error!</h3><p>" . mysqli_error($dbCon) . "</p><a href='../signup.php'>Go Back</a>");
    }

    $dbCon->close();  

    // Redirect to login page upon successful registration
    header('location:../signin.php?success=registered');
    exit();
?>
