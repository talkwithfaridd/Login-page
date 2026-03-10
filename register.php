<?php
include("config/database.php");

if(isset($_POST['register'])){

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

$sql = "INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

$conn->query($sql);

echo "Akun berhasil dibuat!";

}
?>

<form method="POST">

<input type="text" name="username" placeholder="username"><br><br>

<input type="email" name="email" placeholder="email"><br><br>

<input type="password" name="password" placeholder="password"><br><br>

<button type="submit" name="register">Register</button>

</form>