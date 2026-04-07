<?php
session_start();

if(!isset($_SESSION['admin']))
{
header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>

<body>

<h1>Pharmacy Management System</h1>

<h3>Admin Dashboard</h3>

<a href="add_category.php">Add Category</a><br><br>

<a href="view_category.php">View Category</a><br><br>

<a href="add_medicine.php">Add Medicine</a><br><br>

<a href="view_medicine.php">View Medicine</a><br><br>

<a href="logout.php">Logout</a>

</body>
</html>