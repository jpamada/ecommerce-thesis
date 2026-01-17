<?php

if (isset($_POST['AddUserBTN'])) 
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
    $imageName = $image['name'];
    $imageTmpName = $image['tmp_name'];
    $imageSize = $image['size'];
    $imageError = $image['error'];
    $imageType = pathinfo($imageName, PATHINFO_EXTENSION);
    $allowedExtension = ['jpg', 'jpeg', 'png', 'gif'];

    if (empty($username) || empty($fname) || empty($lname) || empty($email) || empty($contact) || empty($address) || empty($password) || empty($cpassword) || !in_array(strtolower($imageType), $allowedExtension)) 
    {
        header("Location: ../users.php?error=Please fill in all fields and check image type!");
        exit();
    }

    if ($imageError !== 0 || $imageSize > 1000000) 
    {
        header("Location: ../users.php?error=Failed to upload the image or image too large!");
        exit();
    }

    if ($password !== $cpassword || strlen($password) <= 8) 
    {
        header("Location: ../users.php?error=Password does not match or is too short!");
        exit();
    }

    $newImageName = $username . '.' . $imageType;
    $imageDirectory = "../img/users-img/" . $newImageName;
    move_uploaded_file($imageTmpName, $imageDirectory);

    $sql = "SELECT username, user_email, user_contact FROM users WHERE username = ? OR user_email = ? OR user_contact = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: ../users.php?error=SQL Error!");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $contact);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) 
    {
        header("Location: ../users.php?error=Username, Email, or Contact already exists!");
        exit();
    }

    $sql = "INSERT INTO users(user_fname, user_lname, username, user_email, user_contact, user_address, user_password, user_image) VALUES (?,?,?,?,?,?,?,?)";

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: ../users.php?error=SQL Error");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    mysqli_stmt_bind_param($stmt, "ssssssss", $fname, $lname, $username, $email, $contact, $address, $hashedPassword, $newImageName);
    mysqli_stmt_execute($stmt);
    header("Location: ../users.php?success=User successfully registered");
    exit();
} 
else if (isset($_POST['registerbtn'])) 
{
    require 'dbhandler.inc.php';
    $fields = ['fname', 'lname', 'username', 'email', 'contact', 'address', 'password', 'cpassword'];

    foreach ($fields as $field) 
    {
        if (empty($_POST[$field])) 
        {
            header("Location: ../login.php?error=Please fill in all the fields!");
            exit();
        }
    }

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (!preg_match('/^\d{11}$/', $contact) || substr($contact, 0, 2) !== '09') 
    {
        header("Location: ../login.php?error=Contact not accepted!");
        exit();
    } 
    else if ($password !== $cpassword) 
    {
        header("Location: ../login.php?error=Password does not match!");
        exit();
    } else if (strlen($password) <= 8) 
    {
        header("Location: ../login.php?error=Password must be more than 8 characters!");
        exit();
    }

    $image = $_FILES['image'];
    $imageName = $_FILES['image']['name'];
    $imageTmpName = $_FILES['image']['tmp_name'];
    $imageSize = $_FILES['image']['size'];
    $imageError = $_FILES['image']['error'];
    $imageType = pathinfo($imageName, PATHINFO_EXTENSION);

    if (!in_array(strtolower($imageType), ['jpg', 'jpeg', 'png', 'gif'])) 
    {
        header("Location: ../login.php?error=File type is not accepted!");
        exit();
    }
    if ($imageError !== 0 || $imageSize >= 1000000) 
    {
        header("Location: ../login.php?error=Failed to upload the image or image too large!");
        exit();
    }

    $newImageName = $username . '.' . $imageType;
    $imageDirectory = "../img/users-img/" . $newImageName;
    move_uploaded_file($imageTmpName, $imageDirectory);

    $sql = "SELECT username, user_email, user_contact FROM users WHERE username = ? OR user_email = ? OR user_contact = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: ../login.php?error=SQL Error!");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $contact);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) 
    {
        header("Location: ../login.php?error=Username, Email, or Contact already exists!");
        exit();
    }

    $sql = "INSERT INTO users(user_fname, user_lname, username, user_email, user_contact, user_address, user_password, user_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: ../login.php?error=SQL Error");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    mysqli_stmt_bind_param($stmt, "ssssssss", $fname, $lname, $username, $email, $contact, $address, $hashedPassword, $newImageName);
    mysqli_stmt_execute($stmt);
    header("Location: ../home.php?success=User successfully registered");
    exit();
} 
else 
{
    header("Location: ../home.php?error=Unknown Error!");
    exit();
}
?>