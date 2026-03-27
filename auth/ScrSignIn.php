<?php
    // Show errors if there's a database problem
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include ('../config/conDB.php');
      // $dbCon = mysqli_connect('localhost', 'root', '', 'testdb') or die ('Not Connected');
    
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the username from the form
        $username = $_POST["txtUName"];
        $userpw = $_POST["txtPw"];
     } else {
         die("Please submit the form from the signin page.");
     }

        $queryUser = 'SELECT uName, pWord FROM tblUsers';
        $rw = mysqli_query($dbCon, $queryUser);

        // Check if the query failed (e.g. table doesn't exist)
        if (!$rw) {
            die("<h3>Database Error!</h3><p>" . mysqli_error($dbCon) . "</p><p>Did you create the <b>tblUsers</b> table in the <b>testdb</b> database yet?</p>");
        }

        $rows = mysqli_fetch_all($rw, MYSQLI_ASSOC);
        $userChk = "0";
        foreach ($rows as $row) {
            if ($username===$row['uName'] && $userpw===$row['pWord'])
            {
                $userChk = "1";
                break;
            }
        }
        $dbCon->close();  

        if($userChk==="1")
        {
            session_start();
            // Store the username in a session variable
            $_SESSION["username"] = $username;
            // Store the username in a cookie (expires in 1 minute)
            setcookie("username", $username, time() + 180);
            $_SESSION['last_activity'] = time();
            header('location:../home.php');
            exit();
        } else {
            // The teacher's code didn't have an 'else' block, so a wrong password resulted in a blank white screen!
            echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
            echo "<h2 style='color: #ef4444;'>Invalid Username or Password!</h2>";
            echo "<p>The credentials you entered did not match any user in the database.</p>";
            echo "<br><a href='../signin.php' style='padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 5px;'>Try Again</a>";
            echo "</div>";
        }
    
?>
