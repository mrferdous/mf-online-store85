
<?php include 'config.php'; ?>

<?php
$product=$_GET['product'];

if(isset($_POST['submit'])){

$name=$_POST['name'];
$phone=$_POST['phone'];
$address=$_POST['address'];

mysqli_query($conn,"INSERT INTO orders(customer_name,phone,address,product_name)
VALUES('$name','$phone','$address','$product')");

$msg="Order placed successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Order: <?php echo $product; ?></h2>

<?php if(isset($msg)){ echo "<p>$msg</p>"; } ?>

<form method="post">

<input type="text" name="name" placeholder="Your Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<textarea name="address" placeholder="Address"></textarea>

<button name="submit">Place Order</button>

</form>

</body>
</html>
