<?php
$conn = new mysqli("localhost","root","","ngos_system");

if($conn->connect_error){
    die("Database failed");
}
?>