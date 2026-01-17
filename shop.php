<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop Product</title>

    <!-- Default CSS -->
    <link rel="stylesheet" href="css/default.css">
    <!-- Navbar CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Shop CSS -->
    <link rel="stylesheet" href="css/shop.css">
    <!-- Modal CSS -->
    <!-- <link rel="stylesheet" href="css/modal.css"> -->
    <link rel="stylesheet" href="js/shop.js">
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
                <h1>Shop</h1>
            </div>
        </div>
    </div>


    <div class="content-section">
        <?php
        if (isset($_GET['error'])) 
        { ?>

            <div class="alert alert-warning" role="alert">
                <h4 class="alert-heading">Please Login First!</h4>
                <h6>
                    You need to be logged in to fully access the our website. It includes add to cart, ordering system, inquiry and more!
                </h6>
            </div>
        <?php
        }
        ?>

        <div class="ContainerBar">
            <div class="searchBar">
                <input placeholder="Search..." id="searchBar" name="searchBar" type="text">
                <i class="fas fa-search"></i>
                <button class="category-btn" data-category="headgear">Headgear</button>
                <button class="category-btn" data-category="hoodie">Hoodie</button>
                <button class="category-btn" data-category="shirt">Shirt</button>
                <button class="category-btn" data-category="Sweatshirt">Sweatshirt</button>
                <button class="category-btn" data-category="pants">Pants</button>
                <button class="category-btn" data-category="socks">Socks</button>
            </div>
        </div>

        <div class="content-box">
            <div class="product-flex">
                <?php
                $query = "SELECT * FROM products WHERE isDeleted = 0";
                $result = mysqli_query($conn, $query);
                if (!$result) 
                {
                    header("Location: shop.php?error=SQL Error");
                } 
                else 
                {
                    while ($row = mysqli_fetch_assoc($result)) 
                    {
                ?>
                        <div class="product-container">
                            <div class="product">
                                <center class="img-container">
                                    <img src="img/products-img/<?php echo $row['product_image'] ?>" alt="">
                                </center>
                                <div class="about-product">
                                    <div class="product-name">
                                        <h6 class="category" style="text-transform: uppercase;"><?php echo $row['product_category'] ?></h6>
                                        <h6 class="name" style="font-size: larger; text-transform:capitalize;"><?php echo $row['product_name'] ?></h6>
                                    </div>
                                    <div class="align">
                                        <h6 class="price">₱<?php echo $row['product_price'] ?></h6>
                                    </div>

                                    <div class="product-icon">
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#<?php echo $row['product_id']; ?>" class="infoModal"><i class="fa-regular fa-circle-question i-info"></i></button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="<?php echo $row['product_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content" style="width: 100%; max-width:650px;">
                                                    <div class="modal-body">
                                                        <div class="pmodal-container">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            <div class="pmodal-img">
                                                                <img src="img/products-img/<?php echo $row['product_image'] ?>" alt="">
                                                            </div>
                                                            <div class="pmodal-info g-2">
                                                                <div class="pmodal-name">
                                                                    <h6 id="pname"><?php echo $row['product_name'] ?></h6>
                                                                    <h6 id="pcategory"><?php echo $row['product_category'] ?></h6>
                                                                </div>
                                                                <h6 id="pprice">₱<?php echo $row['product_price'] ?></h6>
                                                                <p id="pdesc"><?php echo $row['product_desc'] ?></p>
                                                                <span hidden> <input type="text" class="product_quantity" value="<?php echo $row['product_quantity'] ?>"> </span>
                                                                <button class="btn btn-success atcbtn cartbtn" value="<?php echo $row['product_id'] ?>" style="width: 100%;">Add to Cart</button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="cartbtn" value="<?php echo $row['product_id'] ?>"><i class="fa-solid fa-cart-plus i-cart"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
            </div>
        </div>

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div id="liveToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <img src="..." class="rounded me-2" alt="...">
                    <strong class="me-auto">Bootstrap</strong>
                    <small>11 mins ago</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    Hello, world! This is a toast message.
                </div>
            </div>
        </div>

        <div class="spacing"></div>

        <?php require 'assets/footer.php' ?>
    </div>

<script>
    $(document).ready(function() {
        // Handle text input in the search bar
        $("#searchBar").on("keyup", function() {
            var searchText = $(this).val().toLowerCase();
            $(".product-container").filter(function() {
                var content = $(this).find('.name').text().toLowerCase() + ' ' + $(this).find('.category').text().toLowerCase();
                $(this).toggle(content.indexOf(searchText) !== -1);
            });
        });

        // Handle clicks on category buttons
        $(".category-btn").on("click", function() {
            var category = $(this).attr("data-category").toLowerCase();  // Get the category from the button
            $(".product-container").filter(function() {
                var productCategory = $(this).find('.category').text().toLowerCase();  // Get the category of each product
                $(this).toggle(productCategory === category);  // Show/Hide based on category match
            });
        });
    });
</script>

<script type="text/javascript">
    window.addEventListener("scroll", function() {
        var nav = document.querySelector("nav");
        nav.classList.toggle("sticky", window.scrollY > 0);
    })
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script src="js/cart.js"></script>
<script src="js/product-info.js"></script>
</body>
</html>





    

      


