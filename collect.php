<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("UPDATE food_donations SET status='Collected' WHERE id=$id");

header("Location:dashboard.php");
?>