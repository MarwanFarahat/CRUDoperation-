<?php
include "./header.php";
include "./config.php"; // نفترض هنا إن $conn هو PDO
?>
<h2>Product List</h2>
<a class="btn btn-primary" href="./create.php"> Add New Product</a>

<?php
try {
    $stmt = $conn->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($products) {
        echo "<table class='table table-striped'>";
        echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr>";

        foreach ($products as $row) {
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
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
}

// لا تحتاج لغلق الاتصال بـ PDO يدوياً
include "./footer.php";
?>
