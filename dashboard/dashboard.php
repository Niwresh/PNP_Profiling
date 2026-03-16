<?php
include "../config/database.php";
include "../includes/auth.php";

$total = $conn->query("SELECT COUNT(*) as total FROM persons")->fetch_assoc();
?>

<h1>Dashboard</h1>

<a href="../modules/profiles/add_profile.php">Add Profile</a>
<a href="../modules/profiles/view_profiles.php">View Profiles</a>
<a href="../logout.php">Logout</a>

<hr>

<h3>Total Profiled Individuals</h3>
<?php echo $total['total']; ?>