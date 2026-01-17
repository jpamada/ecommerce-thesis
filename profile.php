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

    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                <h1>Profile</h1>
            </div>
        </div>
    </div>

    <div class="content-section">
        <div class="content-box">
            <div class="card">
                <div class="d-flex align-items-start">
                    <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">
                        <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home"
                            aria-selected="true">Profile</button>
                        <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile"
                            aria-selected="false">Delivery</button>
                        <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-history" type="button" role="tab" aria-controls="v-pills-history"
                            aria-selected="false">History</button>
                        <button class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages"
                            aria-selected="false">Settings</button>
                    </div>
                    <div class="tab-content" id="v-pills-tabContent">
                        <?php

                        require "includes/dbhandler.inc.php";

                        if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== 1) 
                        {
                            header("Location: login.php");
                            exit();
                        }

                        ?>
                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab">
                            <center class="user-img">
                                <img src="img/users-img/<?php echo $_SESSION['user_image']; ?>"
                                    alt="<?php echo $_SESSION['user_image'] ?>">
                                <h6> <?php echo $_SESSION['username'] . " #" . $_SESSION['user_id']; ?> </h6>
                            </center>
                            <div class="user-info">
                                <div class="info">
                                    <i class="fa-solid fa-user"></i>
                                    <h6 class="capitalize">
                                        <?php echo $_SESSION['user_fname'] . " " . $_SESSION['user_lname'] ?>
                                    </h6>
                                </div>
                                <div class="info">
                                    <i class="fa-solid fa-envelope"></i>
                                    <h6><?php echo $_SESSION['user_email']; ?></h6>
                                </div>
                                <div class="info">
                                    <i class="fa-solid fa-phone"></i>
                                    <h6><?php echo $_SESSION['user_contact']; ?></h6>
                                </div>
                                <div class="info">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <h6 class="capitalize"><?php echo $_SESSION['user_address']; ?></h6>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                            aria-labelledby="v-pills-profile-tab">
                            <h5>Delivery Status</h5>
                            <?php
                            $user_id = $_SESSION['user_id'];
                            $sql = "SELECT * FROM orders WHERE user_id = ?";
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
                                    <p class="lead">Order #<?php echo $row['order_id'] ?> <br> Status:
                                        <?php echo $row['status'] ?>
                                    </p>
                                <?php }
                            } ?>
                        </div>

                        <div class="tab-pane fade" id="v-pills-history" role="tabpanel"
                            aria-labelledby="v-pills-profile-tab">...</div>

                        <div class="tab-pane fade d-flex justify-content-center align-items-center"
                            id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">

                            <form class="mb-3" action="includes/user-logout.inc.php" method="POST">
                                <button type="submit" name="logoutbtn" class="btn btn-danger">Logout</button>
                            </form>

                        </div>
                    </div>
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