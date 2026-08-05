<?php
session_start();

if (isset($_SESSION['usersession'])) {
    unset($_SESSION['usersession']);
}

session_destroy();

header("location:Home.php");
?>