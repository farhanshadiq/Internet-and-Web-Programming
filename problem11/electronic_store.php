<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";


$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$productId = $_POST['productId'];
$productName = $_POST['productName'];
$category = $_POST['category'];
$brand = $_POST['brand'];
$price = $_POST['price'];
$Warranty = $_POST['Warranty'];
$releaseDate = $_POST['releaseDate'];
$description = $_POST['description'];

$stock = 0;

$sql = "INSERT INTO product (productId, productName, category, brand, price, stock, Warranty, releaseDate, description)
VALUES ('$productId', '$productName', '$category', '$brand', '$price', '$stock', '$Warranty', '$releaseDate', '$description')";

if (mysqli_query($conn, $sql)) {
    echo "<center><h3> Product added successfully!</h3>";
    echo "<a href='electronic_show.php'>View All Products</a></center>";
} else {
    echo " Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
