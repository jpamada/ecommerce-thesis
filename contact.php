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
    <!-- Profile CSS -->
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/contact.css">
    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <?php require 'assets/navbar.php' ?>
    <?php require 'includes/dbhandler.inc.php' ?>

    <div class="mini-banner">
        <div class="banner-img">
            <div class="content">
                <p>Brand New Products</p>
                <h1>Contact Us</h1>
            </div>
        </div>
    </div>

    <div class="content-section">
        <div class="content-box">
            <div class="contact-from-section mt-150 mb-150">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mb-5 mb-lg-0">
                            <div class="form-title">
                                <h2>Have you any question?</h2>
                                <p>Feel free to reach out to us! Please fill in the required fields.</p>
                            </div>
                            <div id="form_status"></div>
                            <div class="inquiryform">
                                
                                <form method="POST" action="includes/contact.inc.php">
                                    <p>
                                        <input type="text" placeholder="Subject" name="subject">
                                    </p>
                                    <p><textarea name="message"  cols="30" rows="10" placeholder="Message"></textarea></p>
                                   
                                    <p><input type="submit" value="Submit"></p>
                                </form>
                                
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="contact-form-wrap">
                                <div class="contact-form-box">
                                    <h4><i class="fas fa-map"></i> Shop Address</h4>
                                    <p>151 Muralla St <br> Intramuros, Manila <br> 1002 Metro Manila</p> 
                                </div>
                                <div class="contact-form-box">
                                    <h4><i class="far fa-clock"></i> Shop Hours</h4>
                                    <p>MON - FRIDAY: 8 to 9 PM <br> SAT - SUN: 10 to 8 PM </p>
                                </div>
                                <div class="contact-form-box">
                                    <h4><i class="fas fa-address-book"></i> Contact</h4>
                                    <p>Phone: +00 111 222 3333 <br> Email: support@DripHub.ph</p>
                                </div>
                            </div>
                        </div>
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