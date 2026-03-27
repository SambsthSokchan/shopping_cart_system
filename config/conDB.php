<?php
$dbCon = mysqli_connect('localhost', 'root', '', 'testdb');
if (!$dbCon) {
    die('Not Connected: ' . mysqli_connect_error());
}
?>
