<?php

if (isset($_POST['deleteUser'])) 
{
    include('dbhandler.inc.php');

    $user_id = $_POST['delete_user_id'];
    $isDeleted = 1; 

    $sql = "UPDATE users SET isDeleted = ? WHERE user_id = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../users.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, "ii", $isDeleted, $user_id);
        mysqli_stmt_execute($stmt);
        header("location: ../users.php?success=Deleted Successfully");
    }
}
else if (isset($_POST['deleteAccount'])) 
{
    include('dbhandler.inc.php');

    $user_id = $_POST['delete_user_id'];
    $isDeleted = 1; 

    $sql = "UPDATE users SET isDeleted = ? WHERE user_id = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../home.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, "ii", $isDeleted, $user_id);
        mysqli_stmt_execute($stmt);
        session_destroy();
        header("location: ../home.php?success=Deleted Successfully");
        exit();
    }
}

?>