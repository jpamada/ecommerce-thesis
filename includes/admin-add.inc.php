<?php

if (isset($_POST['AddAdminBTN'])) 
{
    require 'dbhandler.inc.php';

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    $image = $_FILES['image'];
    $imageName = $_FILES['image']['name'];
    $imageTmpName = $_FILES['image']['tmp_name'];
    $imageSize = $_FILES['image']['size'];
    $imageError = $_FILES['image']['error'];
    $imageType = $_FILES['image']['type'];

    $extension = explode('.', $imageName);
    $lowercaseExtension = strtolower(end($extension));
    $allowedExtension = array('jpg', 'jpeg', 'png', 'gif');

    if (in_array($lowercaseExtension, $allowedExtension)) 
    {
        if ($imageError === 0) 
        {
            if ($imageSize < 1000000) 
            {
                $newImageName = $username . '.' . $lowercaseExtension;
                $imageDirectory = "../img/admins-img/" . $newImageName;
                move_uploaded_file($imageTmpName, $imageDirectory);

                if (empty($username) || empty($fname) || empty($lname) || empty($email) || empty($contact) || empty($password) || empty($cpassword))
                {
                    header("Location: ../admins.php?error=Please fill in all the fields!");
                } 
                else if ($password != $cpassword) 
                {
                    header("Location: ../admins.php?error=Password does not match!");
                } 
                else 
                {
                    $sql = "SELECT admin_username FROM admins WHERE admin_username = ?";
                    $stmt = mysqli_stmt_init($conn);
                    if (!mysqli_stmt_prepare($stmt, $sql)) 
                    {
                        header("Location: ../admins.php?error=SQL Error!");
                    } 
                    else 
                    {
                        mysqli_stmt_bind_param($stmt, "s", $username);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_store_result($stmt);

                        if (mysqli_stmt_num_rows($stmt) > 0) 
                        {
                            header("Location: ../admins.php?error=Username already exists!");
                        } 
                        else 
                        {
                            $sql = "INSERT INTO admins(admin_fname, admin_lname, admin_username, admin_email, admin_contact, admin_password, admin_image, isAdmin) VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
                            if (!mysqli_stmt_prepare($stmt, $sql)) 
                            {
                                header("location: ../admins.php?error=SQL Error");
                            } 
                            else 
                            {
                                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                                mysqli_stmt_bind_param($stmt, "sssssss", $fname, $lname, $username, $email, $contact, $hashedPassword, $newImageName);
                                mysqli_stmt_execute($stmt);
                                header("location: ../admins.php?success=Admin successfully registered");
                            }
                        }
                    }
                }
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            } 
            else
            {
                header("Location: ../admins.php?error=Image size is too big!");
            }
        } 
        else 
        {
            header("Location: ../admins.php?error=Failed to upload the image!");
        }
    } 
    else 
    {
        header("Location: ../admins.php?error=File type is not accepted!");
    }
} 
else 
{
    header("Location: ../admins.php?error=Unknown Error");
    exit();
}
?>
