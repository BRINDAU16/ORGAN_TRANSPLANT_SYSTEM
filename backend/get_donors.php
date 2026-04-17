<?php
header('Content-Type: application/json');
include 'db.php';

$result = $conn->query("SELECT * FROM donors");

$donors = [];

while ($row = $result->fetch_assoc()) {
    $donors[] = $row;
}

echo json_encode($donors);
?>
