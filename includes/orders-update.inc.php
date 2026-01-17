<?php

if (isset($_POST['orderid'])) 
{
    include 'dbhandler.inc.php';
    $order_id = $_POST['orderid'];
    $sql = "SELECT * FROM orders WHERE isDeleted = 0 AND order_id = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: orders.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, 'i', $order_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo json_encode($row);
        }
    }
} 
else if (isset($_POST['updateOrder'])) 
{
    include('dbhandler.inc.php');
    $status = $_POST['status'];
    $id = $_POST['order_id'];

    if (empty($status))
    {
        header("Location: ../orders.php?error=Please fill the status!");
    } 
    else 
    {
        $sql = "UPDATE orders SET status = ? WHERE order_id = ?";
        $stmt = mysqli_stmt_init($conn);

        if (!mysqli_stmt_prepare($stmt, $sql)) 
        {
            header("location: ../orders.php?error=sqlerror");
        } 
        else 
        {
            mysqli_stmt_bind_param($stmt, "si", $status, $id);
            mysqli_stmt_execute($stmt);
            header("location: ../orders.php?success=Updated Successfully");
        }
    }
}        
else 
{
    header("location: ../orders.php?error=Unknown Error");
    exit();
}
