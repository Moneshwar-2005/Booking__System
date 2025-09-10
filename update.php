<?php
include "db.php";

$id   = intval($_POST['id'] ?? 0);
$name = $_POST['name'] ?? '';
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';

if (!$id || !$name || !$date || !$time) {
    echo "error";
    exit;
}

// Check if another appointment uses the same slot
$check = $mysqli->prepare("SELECT id FROM appointments WHERE date = ? AND time = ? AND id <> ?");
$check->bind_param("ssi", $date, $time, $id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "taken";
    exit;
}

$stmt = $mysqli->prepare("UPDATE appointments SET name = ?, date = ?, time = ? WHERE id = ?");
$stmt->bind_param("sssi", $name, $date, $time, $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "success"; // updated successfully
} else {
    echo "nochange"; // nothing changed, but no error
}
