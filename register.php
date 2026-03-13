<?php
include 'db.php';

if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$role=$_POST['role'];
$city=$_POST['city'];
$contact=$_POST['contact'];

$sql="INSERT INTO users(name,email,password,role,city,contact)
VALUES('$name','$email','$password','$role','$city','$contact')";

$conn->query($sql);
echo "Registration Successful";
}
?>

<form method="POST">
Name:<input type="text" name="name"><br>
Email:<input type="email" name="email"><br>
Password:<input type="password" name="password"><br>

Role:
<select name="role">
<option>Donor</option>
<option>NGO</option>
</select><br>

City:<input type="text" name="city"><br>
Contact:<input type="text" name="contact"><br>

<button name="submit">Register</button>
</form>