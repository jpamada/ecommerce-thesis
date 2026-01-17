<?php

session_start();
require 'dbhandler.inc.php';  

if (!isset($_POST['subject']) || !isset($_POST['message'])) 
{
    header("Location: ../contact.php?error=Please fill all required fields");
    exit();
}

$subject = $_POST['subject'];
$message = $_POST['message'];

if (!isset($_SESSION['user_id'], $_SESSION['user_fname'], $_SESSION['user_lname'], $_SESSION['user_email'], $_SESSION['user_contact'])) 
{
    header("Location: ../login.php?error=Session expired, please log in again");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_fname = $_SESSION['user_fname'];
$user_lname = $_SESSION['user_lname'];
$user_email = $_SESSION['user_email'];
$user_contact = $_SESSION['user_contact'];

$sql = "INSERT INTO inquiry (user_id, user_fname, user_lname, user_email, user_contact, user_subject, user_message) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) 
{
    error_log('MySQL prepare error: ' . mysqli_error($conn));
    header("Location: ../contact.php?error=Internal server error");
    exit();
}

mysqli_stmt_bind_param($stmt, "issssss", $user_id, $user_fname, $user_lname, $user_email, $user_contact, $subject, $message);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) 
{
    mysqli_stmt_close($stmt);

    $updateSql = "UPDATE users SET inquiry_count = inquiry_count + 1 WHERE user_id = ?";
    $updateStmt = mysqli_prepare($conn, $updateSql);

    if (!$updateStmt) 
    {
        error_log('MySQL prepare error: ' . mysqli_error($conn));
        header("Location: ../contact.php?error=Internal server error");
        exit();
    }

    mysqli_stmt_bind_param($updateStmt, "i", $user_id);
    mysqli_stmt_execute($updateStmt);

    if (mysqli_stmt_affected_rows($updateStmt) > 0) 
    {
        header("Location: ../contact.php?success=inquiry_submitted");
    } 
    else 
    {
        header("Location: ../contact.php?error=update_failed");
    }
    mysqli_stmt_close($updateStmt);
} 
else 
{
    header("Location: ../contact.php?error=submission_failed");
    exit();
}

?>
