<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

if (isset($_POST['add_product'])) {
    $name = htmlspecialchars($_POST['name']);
    $price = $_POST['price'];
    $description = htmlspecialchars($_POST['description']);

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $target_dir = "../images/";

    // Validate image type
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($_FILES['image']['type'], $allowed_types)) {
        // Unique filename
        $image_name = time() . "_" . basename($image);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($tmp_name, $target_file)) {
            $stmt = $conn->prepare("INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $price, $description, $image_name]);

            echo "<p style='color:green;'>✅ Product added successfully!</p>";
        } else {
            echo "<p style='color:red;'>❌ Failed to upload image.</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ Only JPG, PNG, and GIF files are allowed.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { width: 50%; margin: 50px auto; background: #fff; padding: 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 8px; }
        h2 { text-align: center; }
        form { display: flex; flex-direction: column; }
        label { margin-bottom: 5px; font-weight: bold; }
        input, textarea { margin-bottom: 20px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #4CAF50; color: #fff; padding: 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #45a049; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { text-decoration: none; color: #4CAF50; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="name">Product Name:</label>
            <input type="text" name="name" id="name" required>

            <label for="price">Price:</label>
            <input type="number" step="0.01" name="price" id="price" required>

            <label for="description">Description:</label>
            <textarea name="description" id="description" required></textarea>

            <label for="image">Image:</label>
            <input type="file" name="image" id="image" accept="image/*" required>

            <button type="submit" name="add_product">Add Product</button>
        </form>
        <div class="back-link">
            <a href="manage_products.php">⬅ Back to Manage Products</a>
        </div>
    </div>
</body>
</html>
