<?php
$conn = mysqli_connect("localhost", "root", "", "test_assignment", 3308);

if (!$conn) {
    die("Database Connection Failed");
}

session_start();
?>
