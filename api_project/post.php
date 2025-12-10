<?php
$conn = new mysqli("localhost", "root", "", "students_db");

$name = $_POST['name'];
$age = $_POST['age'];
$course = $_POST['course'];

$sql = "INSERT INTO students (name, age, course) VALUES ('$name', '$age', '$course')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Data inserted"]);
} else {
    echo json_encode(["message" => "Error"]);
}
?>