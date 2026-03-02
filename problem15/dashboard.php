<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION['name'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>

    <h1>User Dashboard</h1>
    <a href="logout.php">Logout</a>

    <h3>Welcome, <?php echo htmlspecialchars($name); ?>!</h3>

    <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Login Time:</strong> <?php echo date('F d, Y h:i:s A'); ?></p>

</body>
</html>
