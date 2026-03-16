<?php
include "../../config/database.php";

if(isset($_POST['save']))
{

$pid = "PNP-".date("Y")."-".rand(1000,9999);

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$alias = $_POST['alias'];
$gender = $_POST['gender'];
$barangay = $_POST['barangay'];
$address = $_POST['address'];
$status = $_POST['status'];

$conn->query("INSERT INTO persons
(profiling_id,first_name,last_name,alias,gender,barangay,address,status)
VALUES
('$pid','$fname','$lname','$alias','$gender','$barangay','$address','$status')");

echo "Profile Successfully Added";

}
?>

<h2>Add Profile</h2>

<form method="POST">

<input type="text" name="fname" placeholder="First Name" required>

<input type="text" name="lname" placeholder="Last Name" required>

<input type="text" name="alias" placeholder="Alias">

<select name="gender">
<option>Male</option>
<option>Female</option>
</select>

<input type="text" name="barangay" placeholder="Barangay">

<textarea name="address" placeholder="Address"></textarea>

<select name="status">
<option>Under Monitoring</option>
<option>Rehabilitation</option>
<option>Cleared</option>
</select>

<button name="save">Save Profile</button>

</form>