<?php
include 'db.php';

$result=$conn->query("SELECT * FROM food_donations WHERE status='Available'");

while($row=$result->fetch_assoc()){

echo "Food: ".$row['food_name']."<br>";
echo "Quantity: ".$row['quantity']."<br>";
echo "Priority: ".$row['priority']."<br>";

echo "<a href='collect.php?id=".$row['id']."'>Collect</a>";

echo "<hr>";

}
?>

<a href="upload_food.php">Upload Food</a>