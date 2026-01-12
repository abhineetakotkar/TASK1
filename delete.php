<?php
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM users WHERE id=$id");

header("Location: dashboard.php");
?>
