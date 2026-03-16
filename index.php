<?php
// index.php
session_start();

// If already logged in, redirect to dashboard
if(isset($_SESSION['user'])){
    header("Location: dashboard/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNP Profiling System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="landing-container">
    <h1>Philippine National Police</h1>
    <h2>Profiling & Monitoring System</h2>
    <p>
        Welcome to the PNP Profiling System for Oplan Tukhang individuals. 
        Officers can login to manage profiles, monitor case progress, and generate Certificates of Completion (COC).
    </p>

    <a href="login.php" class="button">Login</a>
</div>

</body>
</html>