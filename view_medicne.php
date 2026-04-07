<?php
include("../config.php");

$query = "SELECT * FROM medicines";
$result = mysqli_query($conn,$query);

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Company</th>
<th>Price</th>
<th>Quantity</th>
<th>Expiry</th>
</tr>";

while($row=mysqli_fetch_assoc($result))
{
echo "<tr>
<td>".$row['id']."</td>
<td>".$row['medicine_name']."</td>
<td>".$row['company']."</td>
<td>".$row['price']."</td>
<td>".$row['quantity']."</td>
<td>".$row['expiry_date']."</td>
</tr>";
}

echo "</table>";
?>