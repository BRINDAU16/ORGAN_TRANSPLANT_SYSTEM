<?php
header('Content-Type: application/json');
include 'db.php';

$result = $conn->query("SELECT * FROM recipients");

$patients = [];

while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

echo json_encode($patients);
?>
