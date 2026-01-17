<?php
session_start();
require "dbhandler.inc.php";

if (isset($_POST['logoutbtn'])) 
{
    session_destroy();
    header("Location: ../home.php?success=Logout Success");
    exit();
}

?>