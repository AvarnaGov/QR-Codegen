<?php
$con = new mysqli("localhost","root","","qrcode");

if($con->connect_error)
{
	echo $con->connect_error;
	die("Sorry Database Connection Error!!!");
}



?>