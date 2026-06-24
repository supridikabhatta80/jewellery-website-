<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Jewellery Shop</title>
	<style>
		body{font-family:Arial;background:#f7f7f7;margin:0;padding:40px;text-align:center}
		.container{max-width:800px;margin:0 auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08)}
		nav a{margin:0 10px;color:#0366d6;text-decoration:none;font-weight:600}
		h1{margin-top:0}
	</style>
</head>
<body>

<div class="container">
	<h1>Welcome to Jewellery Shop 💎</h1>
	<p>Browse and manage products for your shop.</p>
	<nav>
		<a href="products.php">Products</a>
		<a href="add_product.php">Add Product</a>
		<a href="register.php">Register</a>
		<a href="login.php">Login</a>
	</nav>
</div>

</body>
</html>
