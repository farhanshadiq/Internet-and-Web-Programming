<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$employee_id = $_POST['employee_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$job_title = $_POST['job_title'];
$salary = $_POST['salary'];

$sql = "INSERT INTO employee (employee_id, first_name, last_name, gender, email, phone, job_title, salary)
VALUES ('$employee_id', '$first_name', '$last_name', '$gender', '$email', '$phone', '$job_title', '$salary')";

if (mysqli_query($conn, $sql)) {
    echo "Employee profile added successfully!";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>