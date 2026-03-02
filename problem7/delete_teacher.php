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

$id = $_GET['id'];

$sql = "DELETE FROM teacher WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    // Redirect after successful delete
    header("Location: teacher_show.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>