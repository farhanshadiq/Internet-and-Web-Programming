<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>
    <center>
        <h2>Student List</h2>

        <?php
        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1' cellpadding='8' cellspacing='0'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Actions</th>
                  </tr>";

            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['studentId']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['contact']}</td>
                        <td>
                            <a href='edit_student.php?id={$row['id']}'>Edit</a> |
                            <a href='delete_student.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
                        </td>
                      </tr>";
            }

            echo "</table>";
        } else {
            echo "No student records found.";
        }

        mysqli_close($conn);
        ?>
    </center>
</body>
</html>
