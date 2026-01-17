<?php

if (isset($_POST['pid'])) 
{
    include 'dbhandler.inc.php';
    $product_id = $_POST['pid'];
    $sql = "SELECT * FROM products WHERE isDeleted = 0 AND product_id = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) 
    {
        header("Location: products.php?error=sqlerror");
    } 
    else 
    {
        mysqli_stmt_bind_param($stmt, 'i', $product_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo json_encode($row);
        }
    }
} 
else if (isset($_POST['updateProduct'])) 
{
    include('dbhandler.inc.php');

    $name = $_POST['product_name'];
    $category = $_POST['product_category'];
    $price = $_POST['product_price'];
    $quantity = $_POST['product_quantity'];
    $description = $_POST['product_desc'];
    $id = $_POST['product_id'];

    if(is_uploaded_file($_FILES['image']['tmp_name'])) 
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
                    $newImageName = $name . '.' . $lowercaseExtension;
                    $imageDirectory = "../img/products-img/" . $newImageName;
                    move_uploaded_file($imageTmpName, $imageDirectory);
                    if (empty($name) || empty($category) || empty($price) || empty($quantity) || empty($description)) 
                    {
                        header("Location: ../products.php?error=Please fill all the fields!");
                    } 
                    else 
                    {
                        $sql = "UPDATE products SET product_name = ?, product_desc = ?, product_price = ?, product_quantity = ?, product_category = ?, product_image = ? WHERE product_id = ?";
                        $stmt = mysqli_stmt_init($conn);
                        if (!mysqli_stmt_prepare($stmt, $sql)) 
                        {
                            header("location: ../products.php?error=sqlerror");
                        } 
                        else 
                        {
                            mysqli_stmt_bind_param($stmt, "ssiissi", $name, $description, $price, $quantity, $category, $newImageName, $id);
                            mysqli_stmt_execute($stmt);
                            header("location: ../products.php?success=Updated Successfully");
                        }
                    }
                }
                else 
                {
                    header("Location: ../products.php?error=Image size is too big!");
                    exit();
                }
            } 
            else 
            {
                header("Location: ../products.php?error=Failed to upload the image!");
                exit();
            }
        } 
        else 
        {
            header("Location: ../products.php?error=File type is not accepted!");
            exit();
        }
    }
    else
    {
        if (empty($name) || empty($category) || empty($price) || empty($quantity) || empty($description)) 
        {
            header("Location: ../products.php?error=Please fill all the fields!");
        } 
        else 
        {
            $sql = "UPDATE products SET product_name = ?, product_desc = ?, product_price = ?, product_quantity = ?, product_category = ? WHERE product_id = ?";
            $stmt = mysqli_stmt_init($conn);
            if (!mysqli_stmt_prepare($stmt, $sql)) 
            {
                header("location: ../products.php?error=sqlerror");
            } 
            else 
            {
                mysqli_stmt_bind_param($stmt, "ssiisi", $name, $description, $price, $quantity, $category, $id);
                mysqli_stmt_execute($stmt);
                header("location: ../products.php?success=Update Successul");
            }
        }
    }
} 
else 
{
    header("location: ../products.php?error=Unknown Error");
}
