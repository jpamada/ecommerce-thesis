<?php

if(isset($_POST['registerbtn'])) 
{
    require 'dbhandler.inc.php';

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    $image = $_FILES['image'];
    $imageName = $_FILES['image']['name'];
    $imageTmpName = $_FILES['image']['tmp_name'];
    $imageSize = $_FILES['image']['size'];
    $imageError = $_FILES['image']['error'];
    $imageType = $_FILES['image']['tmp_name'];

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
                $imageDirectory = "../img/users-img/" . $newImageName;
                move_uploaded_file($imageTmpName, $imageDirectory);

                if (empty($username)) 
                {
                    header("Location: ../login.php?error=Please fill in all the fields!");
                } 
                else if ($password != $cpassword) 
                {
                    header("Location: ../login.php?error=Password does not match!");
                } 
                else 
                {
                    $sql = "SELECT user_email FROM users WHERE user_email = ?";
                    $stmt = mysqli_stmt_init($conn);

                    if (!mysqli_stmt_prepare($stmt, $sql)) 
                    {
                        header("Location: ../login.php?error=SQL Error!");
                        exit();
                    } 
                    else 
                    {
                        mysqli_stmt_bind_param($stmt, "s", $email);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_store_result($stmt);
                        $resultCheck = mysqli_stmt_num_rows($stmt);

                        if ($resultCheck > 0) 
                        {
                            header("location: ../login.php?error=Email already exist!");
                            exit();
                        } 
                        else 
                        {
                            $sql = "INSERT INTO users(user_fname, user_lname, username, user_email, user_contact, user_address, user_password, user_image) VALUES (?,?,?,?,?,?,?,?)";
                            $stmt = mysqli_stmt_init($conn);

                            if (!mysqli_stmt_prepare($stmt, $sql)) 
                            {
                                header("location: ../login.php?error=SQL Error");
                            } 
                            else 
                            {
                                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                                mysqli_stmt_bind_param($stmt, "ssssisss", $fname, $lname, $username, $email, $contact, $address, $hashedPassword, $newImageName);
                                mysqli_stmt_execute($stmt);
                                header("location: ../home.php?success=User successfully registered");
                            }
                        }
                    }
                }

                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            }
            else 
            {
                header("Location: ../login.php?error=Image size is too big!");
                exit();
            }
        } 
        else 
        {
            header("Location: ../login.php?error=Failed to upload the image!");
            exit();
        }
    } 
    else 
    {
        header("Location: ../login.php?error=File type is not accepted!");
        exit();
    }
}

