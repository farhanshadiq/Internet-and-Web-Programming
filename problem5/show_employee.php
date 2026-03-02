<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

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
                <th>Employee ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Job Title</th>
                <th>Salary</th>
              </tr>";

        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['employee_id']}</td>
                    <td>{$row['first_name']}</td>
                    <td>{$row['last_name']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['job_title']}</td>
                    <td>{$row['salary']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "No employee records found.";
    }

    mysqli_close($conn);
    ?>
</center>

</body>
</html>