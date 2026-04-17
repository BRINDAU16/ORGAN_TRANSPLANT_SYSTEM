<?php
include 'db.php';

$conn->query("CREATE TABLE IF NOT EXISTS matchtable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT,
    recipient_id INT
)");

$conn->query("DELETE FROM matchtable");

$sql = "INSERT INTO matchtable (donor_id, recipient_id)
        SELECT d.id, r.id
        FROM donors d
        JOIN recipients r
        ON d.blood_group = r.blood_group
        AND d.organ = r.required_organ
        WHERE d.status = 'Available'";

$conn->query($sql);

$conn->query("UPDATE donors SET status='Donated' WHERE id IN (SELECT donor_id FROM matchtable)");
$conn->query("UPDATE recipients SET status='Matched' WHERE id IN (SELECT recipient_id FROM matchtable)");

echo json_encode(['status' => 'ok']);
?>
