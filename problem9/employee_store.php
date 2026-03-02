<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name       = trim($_POST['name']);
$employeeId = trim($_POST['employeeId']);
$email      = trim($_POST['email']);
$phone      = trim($_POST['phone']);
$department = trim($_POST['department']);
$position   = trim($_POST['position']);
$salary     = trim($_POST['salary']);
$gender     = isset($_POST['gender']) ? trim($_POST['gender']) : "";

$errors = [];


if (empty($name) || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors[] = "Full Name must contain only letters and spaces.";
}

// Validate Employee ID (at least 4 characters)
if (empty($employeeId) || strlen($employeeId) < 4) {
    $errors[] = "Employee ID must be at least 4 characters long.";
}

// Validate Email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email.";
}

// Validate Phone (11 digits)
if (empty($phone) || !preg_match("/^[0-9]{11}$/", $phone)) {
    $errors[] = "Phone number must be 11 digits.";
}

// Validate Department
if (empty($department)) {
    $errors[] = "Please select a department.";
}

// Validate Position
if (empty($position)) {
    $errors[] = "Position is required.";
}

// Validate Salary (positive number)
if (empty($salary) || !is_numeric($salary) || $salary <= 0) {
    $errors[] = "Salary must be a positive number.";
}

// Validate Gender
if (empty($gender)) {
    $errors[] = "Please select your gender.";
}

// Check for errors
if (!empty($errors)) {

    echo "<h3 style='color:red;'>Validation Errors:</h3><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "<a href='employee.html'>Go Back</a>";

} else {

    // Insert data into database
    $sql = "INSERT INTO employee (name, employeeId, email, phone, department, position, salary, gender)
            VALUES ('$name', '$employeeId', '$email', '$phone', '$department', '$position', '$salary', '$gender')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3 style='color:green;'>Employee profile added successfully!</h3>";
        echo "<a href='employee_show.php'>Show the data</a>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>
