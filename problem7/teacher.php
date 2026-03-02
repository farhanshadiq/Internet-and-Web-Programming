<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// Create connection (Procedural)
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = $_POST['name'];
$teacherId = $_POST['teacherId'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$department = $_POST['department'];
$email = $_POST['email'];
$contact = $_POST['contact'];

$sql = "INSERT INTO teacher (name, teacherId, age, gender, department, email, contact)
        VALUES ('$name', '$teacherId', '$age', '$gender', '$department', '$email', '$contact')";

if (mysqli_query($conn, $sql)) {
    echo "Teacher profile added successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>