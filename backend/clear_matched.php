<?php
header('Content-Type: application/json');
include 'db.php';

$conn->query("DELETE FROM donors WHERE id IN (SELECT donor_id FROM matchtable)");
$conn->query("DELETE FROM recipients WHERE id IN (SELECT recipient_id FROM matchtable)");
$conn->query("DELETE FROM matchtable");

echo json_encode(['status' => 'ok']);
?>
