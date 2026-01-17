<?php
session_start();
require "dbhandler.inc.php";

if (isset($_POST['loginbtn'])) 
{

    if(isset($_SESSION['locked']) || $_SESSION['locked'] == 1)
    {
        $difference = time() - $_SESSION['lock_time'];

        if($difference > 5)
        {
            unset($_SESSION['locked']);
            unset($_SESSION['login_attempts']);
        }
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) 
    {
        header("location: ../login.php?error=Please fill all the fields!");
        exit();
    }

    $sql = "SELECT user_id, username, user_password, user_image, user_fname, user_lname, user_email, user_contact, user_address FROM users WHERE isDeleted = 0 AND username = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("location: ../login.php?error=sqlerror");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $userFound = mysqli_fetch_assoc($result);

    if (!$userFound) 
    {
        $sql = "SELECT admin_id as user_id, admin_username as username, admin_password as user_password, 1 as isAdmin FROM admins WHERE isDeleted = 0 AND admin_username = ?";

        if (!mysqli_stmt_prepare($stmt, $sql)) 
        {
            header("location: ../login.php?error=sqlerror");
            exit();
        }

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $userFound = mysqli_fetch_assoc($result);
    }

    if ($userFound) 
    {
        $passwordCheck = password_verify($password, $userFound['user_password']);

        if ($passwordCheck) 
        {
            $_SESSION['isLoggedIn'] = 1;
            $_SESSION['user_id'] = $userFound['user_id'];
            $_SESSION['username'] = $userFound['username'];
            $_SESSION['user_fname'] = $userFound['user_fname'];
            $_SESSION['user_lname'] = $userFound['user_lname'];
            $_SESSION['user_email'] = $userFound['user_email'];
            $_SESSION['user_image'] = $userFound['user_image'];
            $_SESSION['user_contact'] = $userFound['user_contact'];
            $_SESSION['user_address'] = $userFound['user_address'];
            $_SESSION['isAdmin'] = $userFound['isAdmin'] ?? 0;

            if ($_SESSION['isAdmin']) 
            {
                $_SESSION['admin_username'] = $userFound['username'];
                $redirectPage = "users.php";
            } 
            else 
            {
                $redirectPage = "home.php";
            }

            header("location: ../$redirectPage?success=Welcome");
            exit();
        } 
        else 
        {
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            header("location: ../login.php?error=Password does not match");
            exit();
        }
    } 
    else 
    {
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;

        if ($_SESSION['login_attempts'] >= 5) 
        {
            if (!isset($_SESSION['locked'])) 
            {
                $_SESSION['locked'] = time();
            }

            $lock_duration = 100; 
            $time_since_locked = time() - $_SESSION['locked'];

            if ($time_since_locked < $lock_duration) 
            {
                header("Location: ../login.php?error=Account locked. Please wait for 3 minutes.");
                exit();
            } 
            else
            {
                unset($_SESSION['locked']);
                $_SESSION['login_attempts'] = 0;
            }
        }

        header("Location: ../login.php?error=Invalid credentials. Attempts: ".$_SESSION['login_attempts']);
        exit();
    }
} 
else 
{
    header("location: ../login.php?error=invalid_access");
    exit();
}
?>
