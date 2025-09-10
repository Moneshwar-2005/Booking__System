<?php
include "db.php";

$name=$_POST['name']??'';
$date=$_POST['date']??'';
$time=$_POST['time']??'';

if(!$name || !$date || !$time){
    echo"error";
    exit;
}

$check=$mysqli->prepare("SELECT id FROM appointments WHERE date=? AND time=?");
$check->bind_param("ss",$date,$time);
$check->execute();
$check->store_result();


if($check->num_rows>0){
    echo"taken";
    exit;
}
$stmt=$mysqli->prepare("INSERT INTO appointments(name,date,time) VALUES(?,?,?)");
$stmt->bind_param("sss",$name,$date,$time);
$stmt->execute();

if($stmt->affected_rows>0){ echo "success"; }
else{ echo "error"; }

?>