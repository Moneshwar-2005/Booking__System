<?php
include "db.php";

$res = $mysqli->query("SELECT id, name, date, time FROM appointments");
$events = [];

while ($row = $res->fetch_assoc()) {
    $events[] = [
        'id' => $row['id'],
        'title' => $row['name'],
        'start' => $row['date'] . "T" . $row['time'] // format: YYYY-MM-DDTHH:MM
    ];
}

echo json_encode($events);
?>
