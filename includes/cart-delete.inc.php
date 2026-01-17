<?php

if (isset($_POST['deleteCart'])) 
{
    include('dbhandler.inc.php');

    $cart_id = $_POST['delete_cart_id'];
    $isActive = 0;

    $sql = "UPDATE cart SET cart_isActive = ? WHERE cart_id = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../cart.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, "ii", $isActive, $cart_id);
        mysqli_stmt_execute($stmt);
        header("location: ../cart.php?success=Deleted Successfully");
    }
}

?>