<?php
if (isset($_POST['id'])) 
{
    session_start();
    require 'dbhandler.inc.php';

    if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] === 0) 
    {
        header("Location: ../login.php?error=Please log in");
        exit();
    }

    $product_id = $_POST['id'];
    $user_id = $_SESSION['user_id'];
    $session_id = session_id(); 
    $additionalQuantity = 1;
    $stmt = mysqli_prepare($conn, "SELECT product_quantity FROM products WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $productData = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$productData) 
    {
        header("Location: ../products.php?error=Product not found");
        exit();
    }

    $currentStock = $productData['product_quantity'];
    $stmt = mysqli_prepare($conn, "SELECT cart_quantity FROM cart WHERE product_id = ? AND user_id = ? AND session_id = ?");
    mysqli_stmt_bind_param($stmt, "iis", $product_id, $user_id, $session_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cartData = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $currentCartQuantity = $cartData ? $cartData['cart_quantity'] : 0;
    $newCartQuantity = $currentCartQuantity + $additionalQuantity;

    if ($newCartQuantity > $currentStock) 
    {
        header("Location: ../shop.php?error=limited product stock");
        exit();
    }

    if ($cartData) 
    {
        $stmt = mysqli_prepare($conn, "UPDATE cart SET cart_quantity = ? WHERE product_id = ? AND user_id = ? AND session_id = ?");
        mysqli_stmt_bind_param($stmt, "iiis", $newCartQuantity, $product_id, $user_id, $session_id);
    } 
    else 
    {
        $isActive = 1;
        $stmt = mysqli_prepare($conn, "INSERT INTO cart (product_id, user_id, cart_quantity, session_id, cart_isActive) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiisi", $product_id, $user_id, $additionalQuantity, $session_id, $isActive);
    }

    if (!mysqli_stmt_execute($stmt)) 
    {
        header("Location: ../shop.php?error=sqlerror");
        exit();
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: ../shop.php?addtocart=success");
} 
else 
{
    header("Location: ../shop.php?addtocart=failed");
}
?>
