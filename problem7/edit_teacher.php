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

// Fetch teacher data
$sql = "SELECT * FROM teacher WHERE id=$id";
$result = mysqli_query($conn, $sql);

$teacher = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Teacher</title>
</head>
<body>
    <center>
        <h2>Edit Teacher Profile</h2>

        <form action="updateteacher.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>"><br><br>

            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $teacher['name']; ?>" required><br><br>

            <label>Teacher ID:</label>
            <input type="text" name="teacherId" value="<?php echo $teacher['teacherId']; ?>" required><br><br>

            <label>Age:</label>
            <input type="number" name="age" value="<?php echo $teacher['age']; ?>" required><br><br>

            <label>Gender:</label>
            <select name="gender" required>
                <option value="male" <?php if($teacher['gender'] == 'male') echo 'selected'; ?>>Male</option>
                <option value="female" <?php if($teacher['gender'] == 'female') echo 'selected'; ?>>Female</option>
            </select><br><br>

            <label>Department:</label>
            <input type="text" name="department" value="<?php echo $teacher['department']; ?>" required><br><br>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $teacher['email']; ?>" required><br><br>

            <label>Contact:</label>
            <input type="tel" name="contact" value="<?php echo $teacher['contact']; ?>" required><br><br>

            <input type="submit" value="Update">
        </form>
    </center>
</body>
</html>

<?php
mysqli_close($conn);
?>