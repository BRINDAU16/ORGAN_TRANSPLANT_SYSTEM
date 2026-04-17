<?php
include 'db.php';

$name = $_POST['name'];
$age = $_POST['age'];
$blood = $_POST['blood_group'];
$organ = $_POST['required_organ'];
$urgency = $_POST['urgency'];



$sql = "INSERT INTO recipients (name, age, blood_group, required_organ, urgency)
VALUES ('$name', '$age', '$blood', '$organ', '$urgency')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../frontend/offline_prototype.html?success=patient");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>
