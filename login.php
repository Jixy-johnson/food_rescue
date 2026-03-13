<?php
include 'db.php';
session_start();

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$result=$conn->query("SELECT * FROM users 
WHERE email='$email' AND password='$password'");

if($result->num_rows>0){

$user=$result->fetch_assoc();

$_SESSION['user_id']=$user['id'];

header("Location:dashboard.php");

}
else{
echo "Invalid Login";
}

}
?>

<form method="POST">
Email:<input type="email" name="email"><br>
Password:<input type="password" name="password"><br>
<button name="login">Login</button>
</form>