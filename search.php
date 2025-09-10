<?php
include "db.php";

$search = isset($_POST['search']) ? trim($_POST['search']) : "";

$sql = "SELECT * FROM appointments";
if ($search != "") {
    $sql .= " WHERE name LIKE '%" . $mysqli->real_escape_string($search) . "%'";
}
$sql .= " ORDER BY date, time";

$res = $mysqli->query($sql);

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>".htmlspecialchars($row['name'])."</td>
                <td>".$row['date']."</td>
                <td>".$row['time']."</td>
                <td>
                  <a href='javascript:void(0);' 
                     class='btn btn-warning btn-sm editBtn'
                     data-id='".$row['id']."'
                     data-name='".htmlspecialchars($row['name'])."'
                     data-date='".$row['date']."'
                     data-time='".$row['time']."'>
                     Edit
                  </a>
                  <a href='delete.php?id=".$row['id']."' 
                     class='btn btn-danger btn-sm deleteBtn'
                     data-id='".$row['id']."'>
                     Delete
                  </a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No appointments found</td></tr>";
}
?>
