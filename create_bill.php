<?php
include("config.php");

if(isset($_POST['create_bill']))
{

$customer_id = $_POST['customer_id'];
$medicine_id = $_POST['medicine_id'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

$total = $quantity * $price;

$date = date("Y-m-d");

/* Insert into sales table */

$query1 = "INSERT INTO sales (customer_id,sale_date,total_amount)
VALUES ('$customer_id','$date','$total')";

mysqli_query($conn,$query1);

$sale_id = mysqli_insert_id($conn);

/* Insert into sales_details */

$query2 = "INSERT INTO sales_details (sale_id,medicine_id,quantity,price)
VALUES ('$sale_id','$medicine_id','$quantity','$price')";

mysqli_query($conn,$query2);

echo "Bill Created Successfully";

}

?>

<h2>Create Bill</h2>

<form method="post">

Customer ID <br>
<input type="number" name="customer_id"><br><br>

Medicine ID <br>
<input type="number" name="medicine_id"><br><br>

Quantity <br>
<input type="number" name="quantity"><br><br>

Price <br>
<input type="number" name="price"><br><br>

<button name="create_bill">Create Bill</button>

</form>