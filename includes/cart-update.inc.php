<?php
session_start();
if (isset($_POST['itemQtr'])) 
{
    require 'dbhandler.inc.php';

    $itemQtr = $_POST['itemQtr'];
    $cart_id = $_POST['cart_id'];
    $user_id = $_SESSION['user_id'];
    $isActive = 1;

    $sql = "UPDATE carts SET cart_quantity = ? WHERE user_id = ? AND cart_id = ? AND cart_isActive = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        exit();
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, "iiii", $itemQtr, $user_id, $cart_id, $isActive);
        mysqli_stmt_execute($stmt);
        exit();
    }
}
