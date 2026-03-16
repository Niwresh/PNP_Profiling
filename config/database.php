<?php

$conn = new mysqli("localhost","root","","PNP_Profiling");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

?>