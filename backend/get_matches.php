<?php
header('Content-Type: application/json');
include 'db.php';

$sql = "SELECT d.name AS donor_name, r.name AS patient_name, d.organ, r.urgency
        FROM matchtable m
        JOIN donors d ON m.donor_id = d.id
        JOIN recipients r ON m.recipient_id = r.id";

$result = $conn->query($sql);

$matches = [];

while ($row = $result->fetch_assoc()) {
    $matches[] = $row;
}

echo json_encode($matches);

$conn->close();
?>
