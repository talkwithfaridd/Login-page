<?php
session_start();
include("config/database.php");

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

$user = $result->fetch_assoc();

if($user && password_verify($password,$user['password'])){

$_SESSION['username'] = $user['username'];

header("Location: dashboard.php");

}else{

echo "Email atau password salah";

}

}
?>

<form method="POST">

<input type="email" name="email" placeholder="email"><br><br>

<input type="password" name="password" placeholder="password"><br><br>

<button name="login">Login</button>

</form>