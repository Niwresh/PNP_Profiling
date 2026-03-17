<?php
session_start();

/* =========================
   HARDCODED ACCOUNT
========================= */

define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'PNP2024');

$error = '';

if(isset($_POST['login']))
{

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD)
{

$_SESSION['user'] = $username;
header("Location: dashboard/dashboard.php");
exit();

}
else
{
$error = "Invalid Login Credentials";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PNP Profiling System</title>
<link rel="stylesheet" href="./assets//css/login.css">
</head>
<body>

<div class="login-container">

<h2>PNP Profiling System</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<div class="footer">
Philippine National Police<br>
Internal Profiling System
</div>

</div>

</body>
</html>