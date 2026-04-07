<?php
include("../config.php");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM medicines WHERE id='$id'");

header("location:view_medicine.php");
?>