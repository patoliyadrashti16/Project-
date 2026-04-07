<?php
include("../config.php");

if(isset($_POST['add']))
{
$name = $_POST['name'];
$company = $_POST['company'];
$price = $_POST['price'];
$qty = $_POST['quantity'];
$expiry = $_POST['expiry'];

$query = "INSERT INTO medicines(medicine_name,company,price,quantity,expiry_date)
VALUES('$name','$company','$price','$qty','$expiry')";

mysqli_query($conn,$query);

echo "Medicine Added";
}
?>

<form method="post">
<input type="text" name="name" placeholder="Medicine Name">
<input type="text" name="company" placeholder="Company">
<input type="number" name="price" placeholder="Price">
<input type="number" name="quantity" placeholder="Quantity">
<input type="date" name="expiry">
<button name="add">Add Medicine</button>
</form>