<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <!-- Default CSS -->
    <link rel="stylesheet" href="css/default.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- Navbar CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- About CSS -->
    <link rel="stylesheet" href="css/about.css">

    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <?php require 'assets/navbar.php' ?>

    <div class="mini-banner">
        <div class="banner-img">
            <div class="content">
                <p>Brand New Products</p>
                <h1>About</h1>
            </div>
        </div>
    </div>


    <div class="content-section">
        <div class="content-box">

            <div class="about-us">
                <div class="about-us-content ">
                    <h6>Newly Created!</h6>
                    <h1><span class="d-color">We Are</span> <span class="p-color">DripHub</span></h1>
                    <p>
                        Welcome to DripHub, the online destination to effortlessly
                        trendy fashion essentials! Explore into a world where drip meets
                        fashion, with an exclusive selection of drip clothing for every
                        style and occasion. Learn about our easy-to-use website, featuring
                        high-quality images and detailed descriptions to help you find your
                        next apparel favorites.
                    </p>
                    <p>
                        Enjoy secure checkout and fast delivery, making shopping easy.
                        browse our online community of style enthusiasts and purchase items.
                    </p>
                </div>
                <img src="img/rocky.jpg" alt="asap.jpg">
            </div>

            <div class="why-us">
                <div class="row">
                    <h1><span class="d-color">Why</span> <span class="p-color">Choose Us?</span></h1>
                    <div class="col">
                        <div class="why-us-box">
                            <span class="why-us-icon"><i class="fa-solid fa-truck-fast"></i></span>
                            <div class="why-us-content">
                                <h2>Home Delivery</h2>
                                <p>
                                    Our home delivery brings your purchases straight to you, 
                                    freeing up your time for what matters most.
                                </p>
                            </div>
                        </div>
                        <div>
                            <div class="why-us-box">
                                <span class="why-us-icon"><i class="fa-solid fa-shirt"></i></span>
                                <div class="why-us-content">
                                    <h2>Wide Selection</h2>
                                    <p>
                                        Browse a vast product catalog, often exceeding what
                                        physical stores can offer due to space limitations.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="why-us-box">
                            <span class="why-us-icon"><i class="fa-solid fa-cart-shopping"></i></span>
                            <div class="why-us-content">
                                <h2>Effortless Checkout</h2>
                                <p>
                                    Complete your purchase in minutes, skipping checkout lines and crowds.
                                </p>
                            </div>
                        </div>
                        <div class="why-us-box">
                            <span class="why-us-icon"><i class="fa-solid fa-hand-pointer"></i></span>
                            <div class="why-us-content">
                                <h2>User-Friendly Interface</h2>
                                <p>
                                    Enjoy a website that's easy to navigate, search, and find what you're looking for.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="our-team">
                <div class="our-team-header">
                    <h1><span class="b-color">Our</span> <span class="p-color">Team</span></h1>
                    <p>One Team, One Goal!</p>
                </div>
                <div class="members">
                    <div class="member">
                        <img src="img/retuya.jpg" alt="Retuya.jpg">
                        <h3>John Gabriel Retuya</h3>
                        <h6>Team Leader</h6>
                    </div>
                    <div class="member">
                        <img src="img/pacuan.jpg" alt="Pacuan.jpg">
                        <h3>Reynel Pacuan</h3>
                        <h6>Assistant Leader</h6>
                    </div>
                    <div class="member">
                        <img src="img/pamada.jpg" alt="Pamada.jpg">
                        <h3>Johnrey Pamada</h3>
                        <h6>Member</h6>
                    </div>
                </div>
                <div class="members">
                    <div class="member">
                        <img src="img/manalili.jpg" alt="Manalili.jpg">
                        <h3>Ivan Clifford Manalili</h3>
                        <h6>Member</h6>
                    </div>
                    <div class="member">
                        <img src="img/eslegue.jpg" alt="Eslegue.jpg">
                        <h3>Harvery Eslegue</h3>
                        <h6>Member</h6>
                    </div>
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