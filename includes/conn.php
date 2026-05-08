<?php
$servername = 'localhost';
$username = 'u400971583_Duniverse';
$password = "Lawrence..41910";
$db = 'u400971583_xallyvest';
$conn = mysqli_connect($servername, $username, $password,$db);

if (!$conn) {
	die("connection failed: " . mysqli_connect_error());

}

?>