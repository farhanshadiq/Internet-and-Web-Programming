<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name      = trim($_POST['name']);
$studentId = trim($_POST['studentId']);
$age       = trim($_POST['age']);
$gender    = isset($_POST['gender']) ? trim($_POST['gender']) : "";
$course    = trim($_POST['course']);
$year      = trim($_POST['year']);
$email     = trim($_POST['email']);
$contact   = trim($_POST['contact']);

$errors = [];


if (empty($name) || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors[] = "Full Name must contain only letters and spaces.";
}

if (empty($studentId) || strlen($studentId) < 4) {
    $errors[] = "Student ID must be at least 4 characters long.";
}

if (empty($age) || $age < 16 || $age > 60) {
    $errors[] = "Age must be between 16 and 60.";
}

if (empty($gender)) {
    $errors[] = "Please select your gender.";
}

if (empty($course)) {
    $errors[] = "Course is required.";
}

if (empty($year)) {
    $errors[] = "Please select your year level.";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email.";
}

if (empty($contact) || !preg_match("/^[0-9]{11}$/", $contact)) {
    $errors[] = "Contact number must be 11 digits.";
}

if (!empty($errors)) {

    echo "<h3 style='color:red;'>Validation Errors:</h3><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "<a href='student.html'>Go Back</a>";

} else {

    
    $sql = "INSERT INTO student (name, studentId, age, gender, course, year, email, contact)
            VALUES ('$name', '$studentId', '$age', '$gender', '$course', '$year', '$email', '$contact')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3 style='color:green;'>Student profile added successfully!</h3>";
        echo "<a href='show_student.php'>Show the data</a>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>