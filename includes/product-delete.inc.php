<?php

	if(isset($_POST['deleteProduct']))
    {
        include('dbhandler.inc.php');
		$product_id = $_POST['delete_product_id'];
		$isDeleted = 1;
		
		$sql = "UPDATE products SET isDeleted = ? WHERE product_id = ?";
        $stmt = mysqli_stmt_init($conn);
        if(!mysqli_stmt_prepare($stmt,$sql))
        {
            header("location: ../products.php?error=sqlerror");
        }
        else
        {
            mysqli_stmt_bind_param($stmt,"ii",$isDeleted,$product_id );
            mysqli_stmt_execute($stmt);
            header("location: ../products.php?success=Deleted Successfully");
        }
	}
?>