<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM product";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electronic Product List</title>
   
</head>
<body>
<center>
<h2>Electronic Product List</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ID</th>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Warranty</th>
            <th>Release Date</th>
            <th>Description</th>
          </tr>";

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['productId']}</td>
                <td>{$row['productName']}</td>
                <td>{$row['category']}</td>
                <td>{$row['brand']}</td>
                <td>{$row['price']}</td>
                <td>{$row['stock']}</td>
                <td>{$row['Warranty']}</td>
                <td>{$row['releaseDate']}</td>
                <td>{$row['description']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<center><p>No products found.</p></center>";
}


mysqli_close($conn);
?>
</center>

</body>
</html>
