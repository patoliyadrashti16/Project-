<?php
session_start();
include("config.php");

if(isset($_POST['login']))
{
$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1)
{
$_SESSION['admin']=$username;
header("location:dashboard.php");
}
else
{
echo "Login Failed";
}
}
?>

<form method="post">
<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>