<?php
session_start();
if (isset($_POST['orderbtn'])) 
{
    require 'dbhandler.inc.php';

    $user_id = $_SESSION['user_id'];
    $cart_id = $_SESSION['cart_id'];
    $total_price = $_SESSION['total_price'];
    $status = "pending";
    $payment = "COD";
    $isActive = 0;
    $checked_out = 1;
    $order_id = 1;
    $username = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = "hello";

    if (isset($_POST['user-info'])) 
    {
        $username = $_SESSION['username'];
        $email = $_SESSION['user_email'];
        $contact = $_SESSION['user_contact'];
        $user_info = 1;
    } 
    else 
    {
        $user_info = 0;
    }

    if (isset($_POST['user-address'])) 
    {
        $address = $_SESSION['user_address'];
        $user_address = 1;
    } 
    else 
    {
        $user_address = 0;
    }

    if ($user_info == 0) 
    {
        if (empty($name) || empty($email) || empty($contact)) 
        {
            header("location: ../checkout.php?error=Please fill all the fields!");
            exit();
        }
    } 
    else if ($user_address = 0) 
    {
        if (empty($region) || empty($house) || empty($street) || empty($city) || empty($postal)) 
        {
            header("location: ../checkout.php?error=Please fill all the fields!");
            exit();
        }
    }

    if ($total_price != 0) 
    {
        $sql = "INSERT INTO orders (order_email, order_contact, status, payment_mode, order_address, user_id, total_price, order_date) 
                VALUES (?, ?, 'pending', 'COD', ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        
        if (!$stmt) 
        {
            header('Location: ../checkout.php?error=sqlerror');
            exit();
        }
    
        mysqli_stmt_bind_param($stmt, "sssii", $email, $contact, $address, $user_id, $total_price);
    
        if (mysqli_stmt_execute($stmt)) 
        {
            $order_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            header("Location: ../profile.php?success=Order Sent&order_id=" . $order_id);
            exit();
        } 
        else 
        {
            header('Location: ../checkout.php?error=executionfailed');
            exit();
        }
    }
    

    foreach ($_SESSION['cart'] as $item) 
    {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);  

        if (!$stmt) 
        {
            echo "Prepare failed: " . mysqli_error($conn);
            continue;
        }

        mysqli_stmt_bind_param($stmt, "iiii", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        if (!mysqli_stmt_execute($stmt)) 
        {
            echo "Execute failed: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }

    header("location: ../checkout.php?success=Order Place Successfully"); 
    print_r($_SESSION['cart']);
    unset($_SESSION['cart']);
    header("Location: ../profile.php?order=success"); 
}
else 
{
    header("Location: ../checkout.php?error=unauthorized_access");
}
  
?>