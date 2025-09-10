<?php
$mysqli= new mysqli("localhost","root","","booking_db");
if ($mysqli->connect_error) {
    die("Failed to Connect".$mysqli->connect_error);
}


?>