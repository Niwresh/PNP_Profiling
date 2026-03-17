<?php
include "../config/database.php";

$total = $conn->query("SELECT COUNT(*) as total FROM persons")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../assets//css/dashboard.css">
<title>PNP Profiling Dashboard</title>

</head>

<body>

<div class="header">
PNP Profiling System Dashboard
</div>

<div class="container">

<div class="nav-buttons">

<a href="../modules/profiles/add_profile.php">Add Profile</a>

<a href="../modules/profiles/view_profiles.php">View Profiles</a>

<a href="../logout.php">Logout</a>

</div>

<div class="dashboard-grid">

<div class="card">

<h3>Total Profiled Individuals</h3>

<div class="number">
<?php echo $total['total']; ?>
</div>

</div>

</div>

<div class="footer">
Philippine National Police Profiling System
</div>

</div>

</body>
</html>