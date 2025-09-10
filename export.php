<?php
include "db.php"; // DB connection

$filename = 'appointments_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$out = fopen('php://output', 'w');

// Header row
fputcsv($out, ['Name', 'Date', 'Time']);

// Fetch all appointments
$sql = "SELECT name, date, time FROM appointments ORDER BY date, time";
$res = $mysqli->query($sql);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        fputcsv($out, [$row['name'], $row['date'], $row['time']]);
    }
}

fclose($out);
exit;
?>