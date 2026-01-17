<?php

if (isset($_POST['uid'])) 
{
    include 'dbhandler.inc.php';

    $user_id = $_POST['uid'];

    $sql = "SELECT * FROM users WHERE isDeleted = 0 AND user_id = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: users.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo json_encode($row);
        }
    }
} 
else if (isset($_POST['updateUser'])) 
{
    include('dbhandler.inc.php');

    $id = $_POST['user_id'];
    $fname = $_POST['user_fname'];
    $lname = $_POST['user_lname'];
    $username = $_POST['username'];
    $email = $_POST['user_email'];
    $contact = $_POST['user_contact'];
    $address = $_POST['user_address'];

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
                    $imageDirectory = "../img/users-img/" . $newImageName;
                    move_uploaded_file($imageTmpName, $imageDirectory);

                    if (empty($fname) || empty($lname) || empty($username) || empty($email) || empty($contact) || empty($address)) 
                    {
                        header("Location: ../users.php?error=Please fill all the fields!");
                    } 
                    else 
                    {
                        $sql = "UPDATE users SET user_fname = ?, user_lname = ?, username = ?, user_email = ?, user_contact = ?, user_address = ?, user_image = ? WHERE user_id = ?";
                        $stmt = mysqli_stmt_init($conn);

                        if (!mysqli_stmt_prepare($stmt, $sql)) 
                        {
                            header("location: ../users.php?error=sqlerror");
                        } 
                        else 
                        {
                            mysqli_stmt_bind_param($stmt, "ssssissi", $fname, $lname, $username, $email, $contact, $address, $newImageName, $id);
                            mysqli_stmt_execute($stmt);
                            header("location: ../users.php?success=Updated Successfully!");
                        }
                    }
                } 
                else 
                {
                    header("Location: ../users.php?error=Image size is too big!");
                    exit();
                }
            } 
            else 
            {
                header("Location: ../users.php?error=Failed to upload the image!");
                exit();
            }
        } 
        else 
        {
            header("Location: ../users.php?error=File type is not accepted!");
            exit();
        }
    }
    else
    {
        if (empty($fname) || empty($lname) || empty($username) || empty($email) || empty($contact) || empty($address)) 
        {
            header("Location: ../users.php?error=Please fill all the fields!");
        } 
        else 
        {
            $sql = "UPDATE users SET user_fname = ?, user_lname = ?, username = ?, user_email = ?, user_contact = ?, user_address = ? WHERE user_id = ?";
            $stmt = mysqli_stmt_init($conn);

            if (!mysqli_stmt_prepare($stmt, $sql)) 
            {
                header("location: ../users.php?error=sqlerror");
            } 
            else 
            {
                mysqli_stmt_bind_param($stmt, "ssssisi", $fname, $lname, $username, $email, $contact, $address, $id);
                mysqli_stmt_execute($stmt);
                header("location: ../users.php?success=Update Successful");
            }
        }
    }
} 
else 
{
    header("location: ../users.php?error=Unknown Error");
}
