<?php
$conn = mysqli_connect("localhost", "root", "", "food_rescue");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

if(isset($_POST['submit'])){

    $donor_name = $_POST['donor_name'];
    $food_name = $_POST['food_name'];
    $quantity = $_POST['quantity'];
    $location = $_POST['location'];

    $query = "INSERT INTO food_donations 
              (donor_name, food_name, quantity, location) 
              VALUES 
              ('$donor_name', '$food_name', '$quantity', '$location')";

    $result = mysqli_query($conn, $query);

    if($result){
        $message = "Food Uploaded Successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donate Food</title>
</head>
<body>

<h2>Donate Food</h2>

<?php
if($message != ""){
    echo "<h3 style='color:green;'>$message</h3>";
}
?>

<form method="POST">

    Donor Name:<br>
    <input type="text" name="donor_name" required><br><br>

    Food Name:<br>
    <input type="text" name="food_name" required><br><br>

    Quantity (kg):<br>
    <input type="number" name="quantity" required><br><br>

    Location:<br>
    <input type="text" name="location" required><br><br>

    <input type="submit" name="submit" value="Submit">

</form>

</body>
</html>