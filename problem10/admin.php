<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>

    <h1>Admin Panel</h1>
    <a href="logout.php">Logout</a>

    <h3>Welcome, <?php echo htmlspecialchars($username); ?>!</h3>

    <p>You have successfully logged into the admin panel.</p>
    <p>This is a secure area accessible only to authenticated users.</p>

</body>
</html>
