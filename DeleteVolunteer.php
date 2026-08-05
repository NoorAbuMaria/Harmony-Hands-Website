<?php
include("Connect.php");

if (isset($_GET["ID"])) {
    $ID = $_GET["ID"];
    $sql = "DELETE FROM volunteer WHERE ID=$ID";
    $res = mysqli_query($connect, $sql);
    if ($res) {
        header('Location: MyProfile.php');

    } else {
        die(mysqli_error($connect));
    }
}

?>