<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

/* Create connection */
$conn = mysqli_connect($servername, $username, $password, $dbname);

/* Check connection */
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* SQL query */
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

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['ID']}</td>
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

    /* Close connection */
    mysqli_close($conn);
    ?>
</center>

</body>
</html>