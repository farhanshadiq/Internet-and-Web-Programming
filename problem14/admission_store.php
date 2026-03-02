<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$applicationId = $_POST['applicationId'];
$fullName = $_POST['fullName'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$degree = $_POST['degree'];
$university = $_POST['university'];
$cgpa = $_POST['cgpa'];
$passingYear = $_POST['passingYear'];
$desiredProgram = $_POST['desiredProgram'];
$sop = $_POST['sop'];

$sql = "INSERT INTO graduate_admission (applicationId, fullName, email, phone, dob, gender, degree, university, cgpa, passingYear, desiredProgram, sop)
VALUES ('$applicationId', '$fullName', '$email', '$phone', '$dob', '$gender', '$degree', '$university', '$cgpa', '$passingYear', '$desiredProgram', '$sop')";

if (mysqli_query($conn, $sql)) {
    echo "<center><h3>Application submitted successfully!</h3>";
    echo "<a href='admission_show.php'>View Applicant Profiles</a></center>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
