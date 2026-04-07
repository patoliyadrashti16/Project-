<?php
include("config.php");

$query = "SELECT * FROM categories";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
<title>View Category</title>
</head>

<body>

<h2>Category List</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Category Name</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['category_name']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>