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
    <!-- Login CSS -->
    <link rel="stylesheet" href="css/login.css">
    <!-- Modal CSS -->
    <link rel="stylesheet" href="css/modal.css">

    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>
    <?php require 'assets/navbar.php';?>
    
    <div class="mini-banner">
        <div class="banner-img">
            <div class="content">
                <p>Brand New Products</p>
                <h1>Login</h1>
            </div>
        </div>
    </div>
    
    <?php 

    if (!isset($_SESSION['login_attempts'])) 
    {
        $_SESSION['login_attempts'] = 0; 
    }
     ?>

    <div class="content-section">
        <div class="content">
            <div class="alert-notif">
                <?php
                if (isset($_GET['error'])) 
                { ?>

                    <div class="alert alert-warning d-flex justify-content-start flex-column align-items-start" role="alert">
                        <h4 class="alert-heading">Please Login First!</h4>
                        <h6>
                            You need to be logged in to access the add to cart page.
                        </h6>
                    </div>
                <?php
                }
                ?>

            </div>
            <div class="flex-div">
                <div class="name-content">
                    <h1 class="logo">DripHub</h1>
                    <p>Wear the best clothing quality around the world.</p>
                </div>
                <form class="login-form" action="includes/user-login.inc.php" method="POST" autocomplete="off">

                    <input type="text" class="form-control" name="username" id="username" placeholder="Username">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password">

                    <button type="submit" name="loginbtn" id="loginbtn" class="login">Log In</button>
                    
                    <?php if (isset($_GET['error']))
                    { ?>
                        <p class="lead" style="color: red;"><?php echo $_GET['error'] ?></p>
                    <?php } ?>

                    <hr>
                    <button type="button" class="create-account" data-bs-toggle="modal" data-bs-target="#registerModal">
                        Create New Account
                    </button>
                </form>
            </div>
        </div>

        <?php require 'assets/footer.php' ?>
    </div>

    <div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="registerModalLabel">Sign Up</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/user-add.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="modal-body">

                        <div class="form-group mb-4">
                            <div class="form-box">
                                <h6 class="label mb-3">First Name</h6>
                                <input type="text" class="form-control" name="fname">
                            </div>

                            <div class="form-box">
                                <h6 class="label mb-3">Last Name</h6>
                                <input type="text" class="form-control" name="lname">
                            </div>
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Username</h6>
                            <input type="text" class="form-control" name="username">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Email</h6>
                            <input type="email" class="form-control" name="email">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Contact</h6>
                            <input type="tel" class="form-control" name="contact">
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-box">
                                <h6 class="label mb-3">Password</h6>
                                <input type="password" class="form-control" name="password">
                            </div>

                            <div class="form-box">
                                <h6 class="label mb-3">Confirm Password</h6>
                                <input type="password" class="form-control" name="cpassword">
                            </div>
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Address <span class="address-label">(House No, Street Name, Barangay, City)</span> </h6>
                            <input type="text" class="form-control" name="address">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Profile Image</h6>
                            <input class="form-control" type="file" name="image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary modal-btn close-btn" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="registerbtn" class="btn btn-success modal-btn">Sign Up</button>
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

</body>

</html>