<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_GET['id'];

$sql = "SELECT * FROM student WHERE id=$id";
$result = mysqli_query($conn, $sql);

$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>
<body>
    <center>
        <h2>Edit Student Profile</h2>

        <form action="update_student.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $student['id']; ?>"><br><br>

            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>

            <label>Student ID:</label>
            <input type="text" name="studentId" value="<?php echo $student['studentId']; ?>" required><br><br>

            <label>Age:</label>
            <input type="number" name="age" value="<?php echo $student['age']; ?>" required><br><br>

            <label>Gender:</label>
            <select name="gender" required>
                <option value="male" <?php if($student['gender'] == 'male') echo 'selected'; ?>>Male</option>
                <option value="female" <?php if($student['gender'] == 'female') echo 'selected'; ?>>Female</option>
            </select><br><br>

            <label>Department:</label>
            <input type="text" name="department" value="<?php echo $student['department']; ?>" required><br><br>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>

            <label>Contact:</label>
            <input type="tel" name="contact" value="<?php echo $student['contact']; ?>" required><br><br>

            <input type="submit" value="Update">
        </form>
    </center>
</body>
</html>

<?php
mysqli_close($conn);
?>
