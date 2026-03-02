<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$productName = $_POST['productName'];
$productId = $_POST['productId'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$brand = $_POST['brand'];
$releaseDate = $_POST['releaseDate'];
$description = $_POST['description'];

$sql = "INSERT INTO product (productName, productId, category, price, stock, brand, releaseDate, description)
VALUES ('$productName', '$productId', '$category', '$price', '$stock', '$brand', '$releaseDate', '$description')";

if (mysqli_query($conn, $sql)) {
    echo "Product added successfully!";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>