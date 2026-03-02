<?php

$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $db_username, $db_password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve and sanitize form data
$name = trim($_POST['name']);
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$contact = trim($_POST['contact']);

$errors = [];

// Server-side validation

// Validate Name (only letters and spaces)
if (empty($name) || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors[] = "Name must contain only letters and spaces.";
}

// Validate Username (alphanumeric, 4-20 characters)
if (empty($username) || !preg_match("/^[A-Za-z0-9]{4,20}$/", $username)) {
    $errors[] = "Username must be 4-20 alphanumeric characters.";
}

// Check if username already exists
$check_username = "SELECT * FROM problem15 WHERE username = '$username'";
$result = mysqli_query($conn, $check_username);
if (mysqli_num_rows($result) > 0) {
    $errors[] = "Username already exists. Please choose another.";
}

// Validate Email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Check if email already exists
$check_email = "SELECT * FROM problem15 WHERE email = '$email'";
$result = mysqli_query($conn, $check_email);
if (mysqli_num_rows($result) > 0) {
    $errors[] = "Email already registered.";
}

// Validate Password (minimum 6 characters)
if (empty($password) || strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters long.";
}

// Validate Contact Number (11 digits)
if (empty($contact) || !preg_match("/^[0-9]{11}$/", $contact)) {
    $errors[] = "Contact number must be 11 digits.";
}

// Check for errors
if (!empty($errors)) {
    echo "<h3 style='color:red;'>Validation Errors:</h3><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "<a href='registration.php'>Go Back</a>";
} else {
    // Insert data into database
    $sql = "INSERT INTO problem15 (name, username, email, password, contact)
            VALUES ('$name', '$username', '$email', '$password', '$contact')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3 style='color:green;'>Registration Successful!</h3>";
        echo "<p>You can now login with your credentials.</p>";
        echo "<a href='login.php'>Go to Login</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>
