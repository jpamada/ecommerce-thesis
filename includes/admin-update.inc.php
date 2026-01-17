<?php

if (isset($_POST['aid'])) 
{
    include 'dbhandler.inc.php';

    $admin_id = $_POST['aid'];

    $sql = "SELECT * FROM admins WHERE isDeleted = 0 AND admin_id = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: admin.php?error=sqlerror");
    } 
    else 
    {

        mysqli_stmt_bind_param($stmt, 'i', $admin_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo json_encode($row);
        }
    }
} 
else if (isset($_POST['updateAdmin'])) 
{
    include('dbhandler.inc.php');

    $id = $_POST['admin_id'];
    $fname = $_POST['admin_fname'];
    $lname = $_POST['admin_lname'];
    $username = $_POST['admin_username'];
    $email = $_POST['admin_email'];
    $contact = $_POST['admin_contact'];

    if (is_uploaded_file($_FILES['image']['tmp_name'])) 
    {
        $image = $_FILES['image'];
        $imageName = $_FILES['image']['name'];
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imageSize = $_FILES['image']['size'];
        $imageError = $_FILES['image']['error'];
        $imageType = $_FILES['image']['type'];

        $extension = explode('.', $imageName);
        $lowercaseExtension = strtolower(end($extension));
        $allowedExtension = array('jpg', 'jpeg', 'png', 'gif');
        echo $lowercaseExtension;
        if (in_array($lowercaseExtension, $allowedExtension)) 
        {
            if ($imageError === 0) 
            {
                if ($imageSize < 1000000) 
                {
                    $newImageName = $username . '.' . $lowercaseExtension;
                    $imageDirectory = "../img/admins-img/" . $newImageName;
                    move_uploaded_file($imageTmpName, $imageDirectory);
                    if (empty($username) || empty($fname) || empty($lname) || empty($email) || empty($contact))
                    {
                        header("Location: ../admins.php?error=Please fill all the fields!");
                    } 
                    else 
                    {
                        $sql = "UPDATE admins SET admin_fname = ?, admin_lname = ?, admin_username = ?, admin_email = ?, admin_contact = ?, admin_image = ? WHERE admin_id = ?";
                        $stmt = mysqli_stmt_init($conn);
                        if (!mysqli_stmt_prepare($stmt, $sql)) 
                        {
                            header("location: ../admins.php?error=sqlerror");
                        } 
                        else 
                        {
                            mysqli_stmt_bind_param($stmt, "ssssisi", $fname, $lname, $username, $email, $contact, $newImageName, $id);
                            mysqli_stmt_execute($stmt);
                            header("location: ../admins.php?success=Updated Successfully!");
                        }
                    }
                } 
                else 
                {
                    header("Location: ../admins.php?error=Image size is too big!");
                    exit();
                }
            } 
            else 
            {
                header("Location: ../admins.php?error=Failed to upload the image!");
                exit();
            }
        } 
        else 
        {
            header("Location: ../admins.php?error=File type is not accepted!");
            exit();
        }
    }
    else{
        if (empty($username) || empty($fname) || empty($lname) || empty($email) || empty($contact))
        {
            header("Location: ../admins.php?error=Please fill all the fields!");
        } 
        else 
        {
            $sql = "UPDATE admins SET admin_fname = ?, admin_lname = ?, admin_username = ?, admin_email = ?, admin_contact = ? WHERE admin_id = ?";
            $stmt = mysqli_stmt_init($conn);
            if (!mysqli_stmt_prepare($stmt, $sql)) 
            {
                header("location: ../admins.php?error=sqlerror");
            } 
            else 
            {
                mysqli_stmt_bind_param($stmt, "ssssii", $fname, $lname, $username, $email, $contact, $id);
                mysqli_stmt_execute($stmt);
                header("location: ../admins.php?success=Update Successful");
            }
        }
    }
} 
else 
{
    header("location: ../admins.php?error=Unknown Error");
}
