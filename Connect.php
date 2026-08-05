<?php

$connect = new mysqli("localhost","root","","vonluteering_website");

if(!$connect) {
    die(mysqli_error($connect));
}

?>