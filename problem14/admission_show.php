<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM graduate_admission";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Graduate Admission Profiles</title>
</head>
<body>
<center>
<h2>Graduate Admission Profiles</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ID</th>
            <th>Application ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Degree</th>
            <th>University</th>
            <th>CGPA</th>
            <th>Passing Year</th>
            <th>Desired Program</th>
            <th>SOP</th>
          </tr>";

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['applicationId']}</td>
                <td>{$row['fullName']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['dob']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['degree']}</td>
                <td>{$row['university']}</td>
                <td>{$row['cgpa']}</td>
                <td>{$row['passingYear']}</td>
                <td>{$row['desiredProgram']}</td>
                <td>{$row['sop']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No admission profiles found.</p>";
}

mysqli_close($conn);
?>
</center>

</body>
</html>
