<?php
include "db.php";

$id = intval($_POST["id"] ?? 0);
if(!$id){
    echo "error in delete";
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM appointments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

if($stmt->affected_rows > 0){
    echo "deleted";
} else {
    echo "error";
}
?>
