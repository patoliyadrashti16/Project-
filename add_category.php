<?php
include("../config.php");

if(isset($_POST['add']))
{
$name = $_POST['name'];

$query = "INSERT INTO categories(category_name)
VALUES('$name')";

mysqli_query($conn,$query);

echo "Category Added";
}
?>

<form method="post">
<input type="text" name="name" placeholder="Category Name">
<button name="add">Add Category</button>
</form>