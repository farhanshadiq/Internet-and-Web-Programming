<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

/* Create connection */
$conn = mysqli_connect($servername, $username, $password, $dbname);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* SQL query */
$sql = "SELECT * FROM employee";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
</head>
<body>

<center>
    <h2>Employee List</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Employee ID</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Gender</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['ID']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['employeeId']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['department']}</td>
                    <td>{$row['position']}</td>
                    <td>{$row['salary']}</td>
                    <td>{$row['gender']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "No employee records found.";
    }

    /* Close connection */
    mysqli_close($conn);
    ?>
</center>

</body>
</html>
