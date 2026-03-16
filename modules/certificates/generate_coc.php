<?php
include "../../config/database.php";

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM persons WHERE id='$id'");
$row = $data->fetch_assoc();

$name = $row['first_name']." ".$row['last_name'];

$conn->query("INSERT INTO certificates
(person_id,certificate_type,date_issued,issued_by)
VALUES
('$id','Certificate of Completion',CURDATE(),'Philippine National Police')");
?>

<h2>CERTIFICATE OF COMPLETION</h2>

<p>This certifies that</p>

<h3><?php echo $name; ?></h3>

<p>has successfully completed the monitoring program under Oplan Tukhang.</p>

<p>Issued by Philippine National Police</p>

<button onclick="window.print()">Print Certificate</button>