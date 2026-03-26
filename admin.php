<?php
include 'db.php';

// Handle Add Product Form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_product'])) {

    $name   = isset($_POST['product_name']) ? mysqli_real_escape_string($conn, $_POST['product_name']) : '';
    $price  = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $stocks = isset($_POST['stocks']) ? intval($_POST['stocks']) : 0;

    // Handle image upload
    $img_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $img_path = $target;
        }
    }

    // Insert into database only if product name is not empty
    if(!empty($name)) {
        mysqli_query($conn, "INSERT INTO products (product_name, price, stocks, image_path)
                             VALUES ('$name', $price, $stocks, '$img_path')");
        echo "<script>alert('Product added successfully'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Please enter a product name');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link href="JDVP/assets/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="jdvpstyle.css" rel="stylesheet">
<style>
body {
    background: #f8f8f8;
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
}
nav {
    background: #c62828;
    padding: 10px 20px;
}
nav a {
    color: white;
    text-decoration: none;
    margin-right: 15px;
    font-weight: bold;
}
nav a.active {
    text-decoration: underline;
}
.admin-container {
    display: flex;
    gap: 30px;
    max-width: 1200px;
    margin: 50px auto;
    flex-wrap: wrap;
}
.form-box, .table-box {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    flex: 1;
    min-width: 300px;
}
.form-box h2, .table-box h2 {
    color: #c62828;
    margin-bottom: 20px;
}
.form-box label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
}
.form-box input, .form-box button {
    width: 100%;
    padding: 8px;
    margin-bottom: 15px;
    border-radius: 6px;
}
.form-box button {
    border: none;
    background: #c62828;
    color: white;
    cursor: pointer;
}
.form-box button:hover {
    background: #b71c1c;
}
table {
    width: 100%;
    border-collapse: collapse;
}
table th, table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}
table th {
    background: #c62828;
    color: white;
}
table img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}
@media(max-width: 900px) {
    .admin-container {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<nav>
    <a href="admin.php" class="active">Admin Panel</a>
</nav>

<div class="admin-container">

    <!-- ADD PRODUCT FORM -->
    <div class="form-box">
        <h2>Add Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="product_name" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" required>

            <label>Stocks</label>
            <input type="number" name="stocks" required>

            <label>Image</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" name="add_product">Add Product</button>
        </form>
    </div>

    <!-- PRODUCTS TABLE -->
    <div class="table-box">
        <h2>Products List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stocks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products");
                while($p = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $p['product_id'] ?></td>
                    <td>
                        <?php if($p['image_path'] != ""): ?>
                            <img src="<?= $p['image_path'] ?>" alt="Product">
                        <?php endif; ?>
                    </td>
                    <td><?= $p['product_name'] ?></td>
                    <td>₱<?= number_format($p['price'],2) ?></td>
                    <td><?= $p['stocks'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<footer style="background:#c62828;color:#fff;text-align:center;padding:15px;margin-top:50px;">
    &copy; 2026 All rights reserved.
</footer>

</body>
</html>
