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
    <!-- Checkout CSS -->
    <link rel="stylesheet" href="css/checkout.css">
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
                <h1>Checkout</h1>
            </div>
        </div>
    </div>

    <div class="content-section">
        <div class="content-box">
            <form action="includes/checkout.inc.php" method="POST">
                <div class="container py-5 d-flex flex-row justify-content-between">
                    <div class="checkout-container">
                        <div class="billing">
                            <p class="mb-0">
                                <a class="btn btn-primary checkout-collapse" data-bs-toggle="collapse" href="#billing" role="button" aria-expanded="false" aria-controls="collapseExample" style="font-weight: 700;">
                                    <i class="fa-solid fa-user"></i>Billing Address
                                </a>
                            </p>
                            <div class="collapse collapse-container" id="billing">
                                <div class="card card-body collapse-card w-100 rounded-0">
                                    <div class="billing-form">

                                        <div class="form-box p-3">
                                            <input type="text" class="form-control py-3" name="name" placeholder="Name">
                                        </div>

                                        <div class="form-box p-3">
                                            <input type="text" class="form-control py-3" name="email" placeholder="Email">
                                        </div>

                                        <div class="form-box p-3">
                                            <input type="tel" class="form-control py-3" name="contact" placeholder="Phone">
                                        </div>

                                        <div class="form-box p-3">
                                            <input type="checkbox" name="user-info">
                                            <label>Use user's information instead.</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="shipping">
                            <p class="mb-0">
                                <a class="btn btn-primary checkout-collapse" data-bs-toggle="collapse" href="#shipping" role="button" aria-expanded="false" aria-controls="collapseExample" style="font-weight: 700;">
                                    <i class="fa-solid fa-location-dot"></i>Shipping Address
                                </a>
                            </p>
                            <div class="collapse collapse-container" id="shipping">
                                <div class="card card-body collapse-card w-100 rounded-0">
                                    <div class="billing-form">

                                        <div class="form-box p-3">
                                            <textarea class="form-control" name="address" id="address"></textarea>
                                        </div>

                                        <div class="form-box p-3">
                                            <label for="">House No/Street Name/Barangay/City</label>
                                            <input type="checkbox" name="user-address" placeholder="House No/Street Name/Barangay/City"><br>
                                            <label>Use user's address instead.</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="payment">
                            <p class="mb-0">
                                <a class="btn btn-primary checkout-collapse" data-bs-toggle="collapse" href="#payment" role="button" aria-expanded="false" aria-controls="collapseExample" style="font-weight: 700;">
                                    <i class="fa-solid fa-credit-card"></i>Payment Method
                                </a>
                            </p>
                            <div class="collapse collapse-container" id="payment">
                                <div class="card card-body collapse-card w-100 rounded-0">
                                    <div class="billing-form d-flex flex-row">

                                        <div class="form-box py">
                                            <input type="radio" class="btn-check" name="options" id="option1" autocomplete="off" checked>
                                            <label class="btn btn-secondary" for="option1">Cash on Delivery</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="total-container">
                        <div class="order-details order-header">
                            <h5 class="mb-3">ORDER DETAILS</h5>

                            <?php
                                $subtotal = 0;
                                $shipping = 40;
                            ?>
                            
                            <?php
                            $user_id = $_SESSION['user_id'];
                            $sql = "SELECT P.product_id, P.product_name, P.product_image, P.product_category, P.product_price, C.cart_quantity, P.product_quantity, C.cart_id
                                FROM products AS P
                                JOIN cart AS C
                                WHERE P.product_id = C.product_id
                                AND C.user_id = ?";
                            $stmt = mysqli_stmt_init($conn);
                            if (!mysqli_stmt_prepare($stmt, $sql)) 
                            {
                                header("Location: products.php?error=SQL Error");
                            } 
                            else 
                            {
                                mysqli_stmt_bind_param($stmt, "i", $user_id);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);

                                while ($row = mysqli_fetch_assoc($result)) 
                                { ?>
                                    <div class="card order-card d-flex flex-row border-0 mb-3" style="min-width: 300px; width: 100%;">
                                        <div class="order-img">
                                            <img src="img/products-img/<?php echo $row['product_image'] ?>" alt="<?php echo $row['product_name'] ?>">
                                        </div>
                                        <div class="order-info">
                                            <h6 class="order-info-header"><?php echo $row['product_name'] ?></h6>
                                            <h6 class="order-label"><?php echo $row['product_category'] ?></h6>
                                            <h6 class="order-label"><?php echo $row['cart_quantity'] . "pcs x ₱" . $row['product_price'] ?></h6>
                                            <h6 class="order-label order-total">Total: ₱<?php echo $row['cart_quantity'] * $row['product_price'] ?></h6>

                                            <?php
                                                $subtotal += ($row['cart_quantity'] * $row['product_price']);
                                                $_SESSION['cart_id'] = $row['cart_id'];
                                            ?>
                                        </div>
                                    </div>
                            <?php }
                            }
                            ?>
                        </div>

                        <div class="order-summary order-header">
                            <h5 class="mb-3">ORDER SUMMARY</h5>

                            <div class="order-total mb-3">
                                <div class="subtotal order-label">
                                    <h6>Subtotal</h6>
                                    <h6>₱<?php echo $subtotal ?></h6>
                                </div>
                                <div class="shipping-fee order-label">
                                    <h6>Shipping</h6>
                                    <h6>₱<?php echo $shipping ?></h6>
                                </div>
                                <div class="total order-info-header">
                                    <h6>Total</h6>
                                    <h6>₱<?php echo $subtotal + $shipping ?></h6>
                                    <?php $_SESSION['total_price'] = $subtotal + $shipping ?>
                                </div>
                            </div>

                            <div class="checkout-buttons d-flex">
                                <button type="submit" name="orderbtn" class="btn btn-primary modal-btn checkout-btn">Order Items</button>
                            </div>
                        </div>
            </form>
        </div>
    </div>

    </div>
        <?php require 'assets/footer.php' ?>
    </div>

    <script type="text/javascript">
        window.addEventListener("scroll", function() {
            var nav = document.querySelector("nav");
            nav.classList.toggle("sticky", window.scrollY > 0);
        })
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>