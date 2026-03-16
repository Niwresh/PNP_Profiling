<?php
include "../../config/database.php";

$result = $conn->query("SELECT * FROM persons");
?>

<h2>Profile List</h2>

<table border="1">

<tr>
<th>Profiling ID</th>
<th>Name</th>
<th>Barangay</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['profiling_id']; ?></td>

<td><?php echo $row['first_name']." ".$row['last_name']; ?></td>

<td><?php echo $row['barangay']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="../certificates/generate_coc.php?id=<?php echo $row['id']; ?>">
Generate COC
</a>

</td>

</tr>

<?php } ?>

</table>