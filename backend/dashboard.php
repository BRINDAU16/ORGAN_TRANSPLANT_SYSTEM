<?php
header('Content-Type: application/json');
include 'db.php';

$donors = $conn->query("SELECT COUNT(*) as count FROM donors")->fetch_assoc()['count'];
$patients = $conn->query("SELECT COUNT(*) as count FROM recipients")->fetch_assoc()['count'];
$available = $conn->query("SELECT COUNT(*) as count FROM donors WHERE status='Available'")->fetch_assoc()['count'];
$matches = 0;
$matchResult = $conn->query("SELECT COUNT(*) as count FROM matchtable");
if ($matchResult) $matches = (int)$matchResult->fetch_assoc()['count'];

echo json_encode([
    "donors" => (int)$donors,
    "patients" => (int)$patients,
    "available" => (int)$available,
    "matches" => $matches
]);

$conn->close();
?>
