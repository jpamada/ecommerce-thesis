<?php
session_start();
require 'dbhandler.inc.php';

if (isset($_POST['deleteOrder'])) 
{
    $orderId = $_POST['delete_order_id'];
    $query = "UPDATE orders SET isDeleted = 1 WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $orderId);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) 
    {
        header("Location: ../orders.php?success=Order deleted");
    } 
    else 
    {
        header("Location: ../orders.php?error=Failed to delete order");
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} 
else 
{
    header("Location: ../orders.php");
}
?>
