<?php

require "dbhandler.inc.php";

if(isset($_POST['AddProductBTN']))
{
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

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

    if(in_array($lowercaseExtension, $allowedExtension))
    {
        if($imageError === 0)
        {
            if($imageSize < 1000000)
            {
                $newImageName = $name.'.'.$lowercaseExtension;
                $imageDirectory = "../img/products-img/".$newImageName;
                move_uploaded_file($imageTmpName, $imageDirectory);
                if(empty($name) || empty($category) || empty($price) || empty($quantity) || empty($description))
                {
                    header("Location: ../products.php?error=Please fill all the fields!");
                }
                else
                {
                    $sql = "SELECT product_name FROM products WHERE product_name = ?";
                    $stmt = mysqli_stmt_init($conn);
                    if(!mysqli_stmt_prepare($stmt,$sql))
                    {
                        header("Location: ../products.php?error=SQL Error!");
                        exit();
                    }
                    else
                    {
                        mysqli_stmt_bind_param($stmt,"s",$name);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_store_result($stmt);
                        $result = mysqli_stmt_num_rows($stmt);
                        if($result > 0 )
                        {
                            header("Location: ../products.php?error=Product already exists!");
                            exit();
                        }
                        else
                        {
                            $sql = "INSERT INTO products(product_name, product_category, product_price, product_quantity, product_desc, product_image) VALUES(?,?,?,?,?,?)";
                            $stmt = mysqli_stmt_init($conn);
                            if(!mysqli_stmt_prepare($stmt,$sql))
                            {
                                header("Location: ../products.php?error=SQL Error!");
                                exit();
                            }
                            else
                            {
                                mysqli_stmt_bind_param($stmt,"ssdiss",$name,$category,$price,$quantity,$description,$newImageName);
                                mysqli_stmt_execute($stmt);
                                header("Location: ../products.php?Product added successfully!");
                                exit();
                            }
                        }
                    }
                }

                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            }
            else
            {
                header("Location: ../users.php?error=Image size is too big!");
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

?>  