<?php

	$serverName = "localhost";
	$dbUserName = "root";
	$dbUserPassword = "";
	$dbName = "website";

	$conn = mysqli_connect($serverName, $dbUserName, $dbUserPassword, $dbName);

	if(!$conn) 
	{
		die("Cant connect to database!");
	}

?>