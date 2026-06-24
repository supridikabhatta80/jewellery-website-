<?php
include("db.php");

if (isset($_POST['add_product'])) {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $description = $_POST['description'] ?? '';

    $imageName = '';
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['image']['tmp_name'];
        $imageName = basename($_FILES['image']['name']);
        $targetDir = __DIR__ . DIRECTORY_SEPARATOR . 'images';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $target = $targetDir . DIRECTORY_SEPARATOR . $imageName;
        move_uploaded_file($tmp, $target);
    }

    $nameEsc = mysqli_real_escape_string($conn, $name);
    $priceEsc = mysqli_real_escape_string($conn, $price);
    $descEsc = mysqli_real_escape_string($conn, $description);
    $imgEsc = mysqli_real_escape_string($conn, $imageName);

    $sql = "INSERT INTO products(name, price, description, image) VALUES('$nameEsc', '$priceEsc', '$descEsc', '$imgEsc')";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        header('Location: products.php');
        exit;
    } else {
        $error = 'Failed to add product.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Product</title>
    <style>
        body{font-family:Arial;margin:0;padding:20px;background:#f7f7f7}
        .box{max-width:500px;margin:30px auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,0.08)}
        input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px}
        button{padding:10px 16px;background:#000;color:#fff;border:none;border-radius:4px;cursor:pointer}
        .error{color:#b00020;margin-bottom:10px}
    </style>
</head>
<body>

<div class="box">
    <h2>Add Product</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product name" required>
        <input type="text" name="price" placeholder="Price" required>
        <textarea name="description" placeholder="Description" rows="4"></textarea>
        <input type="file" name="image" accept="image/*">
        <button type="submit" name="add_product">Add Product</button>
    </form>
</div>

</body>
</html>
