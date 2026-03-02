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
<html>
<head>
    <title>Product List</title>
</head>
<body>

<center>
    <h2>Product List</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Product ID</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Brand</th>
                <th>Release Date</th>
                <th>Description</th>
              </tr>";

        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['productName']}</td>
                    <td>{$row['productId']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['stock']}</td>
                    <td>{$row['brand']}</td>
                    <td>{$row['releaseDate']}</td>
                    <td>{$row['description']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "No products found.";
    }

    mysqli_close($conn);
    ?>
</center>

</body>
</html>