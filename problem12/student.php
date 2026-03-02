<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = $_POST['name'];
$studentId = $_POST['studentId'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$department = $_POST['department'];
$email = $_POST['email'];
$contact = $_POST['contact'];

$sql = "INSERT INTO student (name, studentId, age, gender, department, email, contact)
        VALUES ('$name', '$studentId', '$age', '$gender', '$department', '$email', '$contact')";

if (mysqli_query($conn, $sql)) {
    echo "Student profile added successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
