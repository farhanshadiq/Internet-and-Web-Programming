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
                <th>Full Name</th>
                <th>Student ID</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Email</th>
                <th>Contact</th>
              </tr>";

        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['studentId']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['course']}</td>
                    <td>{$row['year']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['contact']}</td>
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