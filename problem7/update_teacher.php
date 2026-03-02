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

$id = $_POST['id'];
$name = $_POST['name'];
$teacherId = $_POST['teacherId'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$department = $_POST['department'];
$email = $_POST['email'];
$contact = $_POST['contact'];

$sql = "UPDATE teacher SET 
        name='$name',
        teacherId='$teacherId',
        age='$age',
        gender='$gender',
        department='$department',
        email='$email',
        contact='$contact'
        WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Teacher profile updated successfully!";
    echo "<br><a href='teacher_show.php'>Go back to list</a>";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>