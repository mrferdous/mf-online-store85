
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>M&F Fashion Store</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
<h1>M&F Fashion Store</h1>
<a href="admin/login.php">Admin</a>
</header>

<div class="container">

<?php
$q=mysqli_query($conn,"SELECT * FROM products");
while($row=mysqli_fetch_assoc($q)){
?>

<div class="product">
<img src="uploads/<?php echo $row['image']; ?>">
<h3><?php echo $row['name']; ?></h3>
<p>৳<?php echo $row['price']; ?></p>
<a class="btn" href="order.php?product=<?php echo $row['name']; ?>">Order</a>
</div>

<?php } ?>

</div>

</body>
</html>
