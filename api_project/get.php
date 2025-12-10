<?php
$conn = new mysqli("localhost", "root", "", "students_db");

$sql = "SELECT * FROM students";
$result = $conn->query($sql);

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>