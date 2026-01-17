<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home</title>

    <!-- Navbar CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Home CSS -->
    <link rel="stylesheet" href="css/home.css">

    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    </script>


</head>

<body>
    <?php require 'assets/navbar.php' ?>

    <div class="home-banner">
        <video autoplay loop muted class="banner-vid">
            <source src="vid/banner-vid.mp4" type="video/mp4">
        </video>
        <div class="content">
            <h1>Explore More</h1>
            <?php if ($isLoggedIn): ?>
                <a href="shop.php">Shop Now</a> <?php else: ?>
                <a href="login.php?error=Login first to proceed!" class="navlink">Login Now</a>
            <?php endif; ?>

        </div>
    </div>

    <div class="content-section">
        <?php
        require 'includes/dbhandler.inc.php';

        $query = "SELECT product_image FROM products ORDER BY RAND() LIMIT 1";
        $result = mysqli_query($conn, $query);

        $images = array();
        if ($result) 
        {
            $row = mysqli_fetch_assoc($result);
            if ($row) 
            {
                $images = $row['product_image']; 
            }
        } 
        else 
        {
            echo "Error: " . mysqli_error($conn);
        }

        ?>

        <div class="list-section pt-80 pb-80">
            <div class="container align-items-start">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                        <div class="list-box d-flex">
                            <div class="list-icon">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                            <div class="content">
                                <h3>Delivery Option</h3>
                                <p>Pay only in cash</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                        <div class="list-box d-flex">
                            <div class="list-icon">
                                <i class="fas fa-phone-volume"></i>
                            </div>
                            <div class="content">
                                <h3>Weekdays Support</h3>
                                <p>Get support</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="list-box d-flex">
                            <div class="list-icon">
                                <i class="fas fa-sync"></i>
                            </div>
                            <div class="content">
                                <h3>Refund</h3>
                                <p>Get refund within 3 days!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="deal-container">
            <div class="product-deal">
                <div class="deal-img">

                    <?php if (!empty($images)): ?>
                        <img src="img/products-img/<?= htmlspecialchars($images); ?>" alt="Featured Product">
                    <?php else: ?>
                        <p>No image available.</p>
                    <?php endif; ?>
                </div>
                <div class="deal-info">
                    <h1 id="deal-header"><span class="p-color">Our</span> Products</h1>
                    <h6 id="deal-sub">DripHub</h6>
                    <p>Discover our latest collection, where fashion meets function across a diverse range of categories, ensuring a perfect pick for every style and occasion.</p>
                </div>
            </div>
        </div>

        <?php require 'assets/footer.php' ?>
    </div>

    <script type="text/javascript">
        window.addEventListener("scroll", function () {
            var nav = document.querySelector("nav");
            nav.classList.toggle("sticky", window.scrollY > 0);
        })
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>