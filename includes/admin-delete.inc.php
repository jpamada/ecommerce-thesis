<?php

if (isset($_POST['deleteAdmin'])) 
{
    include('dbhandler.inc.php');

    $admin_id = $_POST['delete_admin_id'];
    $isDeleted = 1; 

    $sql = "UPDATE admins SET isDeleted = ? WHERE admin_id = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../admins.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, "ii", $isDeleted, $admin_id);
        mysqli_stmt_execute($stmt);
        header("location: ../admins.php?success=Deleted Successfully");
    }
}

?>