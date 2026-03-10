<?php 

$host = "localhost";
$user = "root";
$pass = "";
$db = "secure_login";

$con = mysqli_connect($host, $user, $pass, $db);


if($con->connect_error){
die("Connection Failed: ".$conn->connect_error);
}

?>
