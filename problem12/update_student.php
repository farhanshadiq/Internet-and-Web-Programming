<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_POST['id'];
$name = $_POST['name'];
$studentId = $_POST['studentId'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$department = $_POST['department'];
$email = $_POST['email'];
$contact = $_POST['contact'];

$sql = "UPDATE student SET 
        name='$name',
        studentId='$studentId',
        age='$age',
        gender='$gender',
        department='$department',
        email='$email',
        contact='$contact'
        WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Student profile updated successfully!";
    echo "<br><a href='student_show.php'>Go back to list</a>";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
