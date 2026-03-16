<?php
session_start();
include "config/database.php";

if(isset($_POST['login']))
{

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = $conn->query("SELECT * FROM officers 
WHERE username='$username' AND password='$password'");

if($query->num_rows > 0)
{
$_SESSION['user']=$username;
header("Location: dashboard/dashboard.php");
}
else
{
$error="Invalid Login";
}

}
?>

<h2>PNP Profiling System</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<?php if(isset($error)) echo $error; ?>