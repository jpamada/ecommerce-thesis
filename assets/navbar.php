<?php
session_start();

if (isset($_SESSION['isLoggedIn']) != NULL) 
{
    $isLoggedIn = 1;
} 
else 
{
    $isLoggedIn = 0;
}
?>

<nav>
    <a href="home.php" class="navlink logo">DripHub</a>
    <div class="menu">
        <ul>
            <li>
                <a href="home.php" class="navlink">Home</a>
            </li>
            <li>
                <?php if ($isLoggedIn) : ?>
                    <a href="shop.php" class="navlink">Shop</a> <?php else : ?>
                    <a href="shop.php?error=Please login first to proceed!" class="navlink">Shop</a>
                <?php endif; ?>
                
            </li>
            <li>
                <?php if ($isLoggedIn) : ?>
                    <a href="profile.php" class="navlink">Profile</a> <?php else : ?>
                    <a href="login.php" class="navlink">Login</a>
                <?php endif; ?>
            </li>
            <li>
                <a href="contact.php" class="navlink">Contact</a>
            </li>
            <li>
                <a href="about.php" class="navlink">About</a>
            </li>
        </ul>
    </div>
    <?php if ($isLoggedIn) : ?>
        <a href="cart.php" class="navlink cart"><i class="fa-solid fa-cart-shopping"></i></a> <?php else :  ?>
        <a href="login.php?error=Please login first to proceed!" class="navlink cart"><i class="fa-solid fa-cart-shopping"></i></a>
    <?php endif; ?>
</nav>

<script type="text/javascript">
    window.addEventListener("scroll", function() {
        var nav = document.querySelector("nav");
        nav.classList.toggle("sticky", window.scrollY > 0);
    })
</script>
