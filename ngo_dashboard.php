<?php
$conn = mysqli_connect("localhost", "root", "", "food_rescue");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT * FROM food_donations";
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NGO Dashboard</title>
</head>
<body>

<h2>Available Food Donations</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Donor Name</th>
    <th>Food Name</th>
    <th>Quantity</th>
    <th>Location</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['donor_name']; ?></td>
    <td><?php echo $row['food_name']; ?></td>
    <td><?php echo $row['quantity']; ?> kg</td>
    <td><?php echo $row['location']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>