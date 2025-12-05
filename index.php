<?php
include "./header.php";
include "./config.php";
?>
<h2>Product List</h2>
<a class="btn btn-primary" href="./create.php"> Add New Product</a>

<?php
$create = "SELECT * FROM products";
$result = mysqli_query($conn, $create);

if ($result && $result->num_rows > 0) {
    echo "<table class='table table-striped'>";
    echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr>";

    while ($row = $result->fetch_assoc()) {
        $id = (int)$row['id'];
        $name = htmlspecialchars($row['name']);
        $price = number_format($row['price'], 2);

        echo "
        <tr>
            <td>$id</td>
            <td>$name</td>
            <td>$$price</td>
            <td>
                <a href='view.php?id={$id}' class='btn btn-info btn-sm'>View</a>
                <a href='edit.php?id={$id}' class='btn btn-warning btn-sm'>Edit</a>
                <form style='display:inline-block' method='post' action='delete.php' 
                      onsubmit=\"return confirm('Are you sure you want to delete this product?');\">
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
                </form>
            </td>
        </tr>
        ";
    }

    echo "</table>";
} else {
    echo '<div class="alert alert-info">No products found.</div>';
}

mysqli_close($conn);
include "./footer.php";
?>
