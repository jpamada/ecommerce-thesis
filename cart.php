<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home</title>

    <!-- Default CSS -->
    <link rel="stylesheet" href="css/default.css">
    <!-- Navbar CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Cart CSS -->
    <link rel="stylesheet" href="css/cart.css">
    <!-- Modal CSS -->
    <link rel="stylesheet" href="css/modal.css">

    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- JQuery CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</head>

<body>
    <?php require 'assets/navbar.php' ?>
    <?php require 'includes/dbhandler.inc.php' ?>

    <div class="mini-banner">
        <div class="banner-img">
            <div class="content">
                <p>Brand New Products</p>
                <h1>Cart</h1>
            </div>
        </div>
    </div>

    <div class="content-section">
        <div class="content-box">
            <div class="container py-5">

                <div class="table-flex">

                    <div class="product-table-container">
                        <table class="product-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Stock</th>
                                    <th>Price</th>
                                    <th>Total Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $subtotal = 0; 
                                    $shippingFee = 40;
                                ?>
                                <?php
                                $user_id = $_SESSION['user_id'];
                                $sql = "SELECT P.product_id, P.product_name, P.product_price, C.cart_quantity, P.product_quantity, C.cart_id, C.cart_isActive
                                        FROM products AS P
                                        JOIN cart AS C
                                        WHERE P.product_id = C.product_id
                                        AND C.user_id = ?
                                        AND C.cart_isActive != 0";
                                $stmt = mysqli_stmt_init($conn);
                                if (!mysqli_stmt_prepare($stmt, $sql)) {
                                    header("Location: products.php?error=SQL Error");
                                } else {
                                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                    while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td class="dlt-product border-1">
                                                <button type="button" class="btn delete_cart_btn" value="<?php echo $row['cart_id'] ?>" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                                    <i class="fa-regular fa-rectangle-xmark"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <h6><?php echo $row['product_name'] ?></h6>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control itemQtr" min="1" max="<?php echo $row['product_quantity'] ?>" value="<?php echo $row['cart_quantity'] ?>" step="1">
                                                <input type="hidden" class="cart_id" value="<?php echo $row['cart_id'] ?>">
                                                
                                                <?php $subtotal += ($row['product_price'] * $row['cart_quantity']); ?>
                                            </td>
                                            <td>
                                                <h6><?php echo $row['product_quantity'] ?></h6>
                                            </td>
                                            <td>
                                                <h6>₱<?php echo $row['product_price'] ?></h6>
                                            </td>
                                            <td>
                                                <h6>₱<?php echo $row['product_price'] * $row['cart_quantity'] ?></h6>
                                            </td>
                                        </tr>
                                <?php }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="total-table-container">
                        <table class="total-table">
                            <thead>
                                <th>Total</th>
                                <th>Price</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Subtotal:</td>
                                    <td>₱<?php echo $subtotal ?></td>
                                </tr>
                                <tr>
                                    <td>Shipping:</td>
                                    <td>₱<?php echo $shippingFee ?></td>
                                </tr>
                                <tr>
                                    <td>Total:</td>
                                    <td>₱<?php echo $subtotal + $shippingFee ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="checkout-buttons">
                        <a href="checkout.php"><button class="btn btn-primary modal-btn checkout-btn">Checkout</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php require 'assets/footer.php' ?>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Remove From Cart</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/cart-delete.inc.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="delete_cart_id" name="delete_cart_id">
                        <h5>Remove this product from your cart?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary close-btn modal-btn" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="deleteCart" class="btn btn-success modal-btn" style="min-width: 140px;">Remove Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        window.addEventListener("scroll", function() {
            var nav = document.querySelector("nav");
            nav.classList.toggle("sticky", window.scrollY > 0);
        })
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="js/cart-update.js"></script>
    <script src="js/cart-delete.js"></script>
</body>

</html>