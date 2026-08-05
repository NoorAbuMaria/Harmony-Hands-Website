<?php
include 'Connect.php';

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    
    $ID = $_GET['VolunteerID'];
    $Status = $_GET['Status'];

    $sql = "UPDATE volunteer SET Status='$Status' WHERE ID='$ID';";
    $res = mysqli_query($connect, $sql);
    if ($res) {
        header('Location: MyProfile.php');
    } else {
        die(mysqli_error($connect));
    }
}

?>