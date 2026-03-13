<?php
$conn = new mysqli("localhost","root","","food_rescue_db");

if($conn->connect_error){
die("Connection Failed");
}
?>