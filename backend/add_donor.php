<?php
include 'db.php';

$name = $_POST['name'];
$age = $_POST['age'];
$blood = $_POST['blood_group'];
$organ = $_POST['organ'];



$sql = "INSERT INTO donors (name, age, blood_group, organ)
VALUES ('$name', '$age', '$blood', '$organ')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../frontend/offline_prototype.html?success=donor");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>
