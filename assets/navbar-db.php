<?php session_start() ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>
    #container {
        margin: 0 auto;
        z-index: 999;
    }

    nav {
        background-color: black;
    }

    nav ul {
        padding: 0;
        margin: 0;
        list-style: none;
        position: relative;
    }
        
    nav ul li {
        display:inline-block;
        background-color: black;
        z-index: 999    ;
    }

    nav a {
        display:block;
        padding:0 10px;	
        color:white;
        font-size:20px;
        line-height: 60px;
        text-decoration:none;
    }

    nav a:hover { 
        background-color: #000000; 
    }

    nav ul ul {
        display: none;
        position: absolute; 
        top: 60px; 
    }
        
    nav ul li:hover > ul {
        display:inherit;
    }
        
    nav ul ul li {
        width:170px;
        float:none;
        display:list-item;
        position: relative;
    }

    li > a:after { 
        content:  ' +'; 
    }

    li > a:only-child:after { 
        content: ''; 
    }

    .menu2 h6, .menu2 button {
        color: white;    
    }

    .menu2 form {
        display: flex;
        margin-top: -55px;
        margin-left: 1700px;
        align-items: end;
        gap: 10px;
    }
</style>

<div id="container">
    <nav>
        <ul>
            <a href="users.php">User</a>
            <li><a style="color: white;">Admin Menu</a>
            <ul>
                <li><a href="admins.php" class="navlink dropbtn">Admin</a></li>
                <li><a href="inquiries.php" class="navlink">Inquiry</a></li>
                <li><a href="orders.php" class="navlink">Order</a></li>
                <li><a href="products.php" class="navlink">Product</a></li>
            </ul>        
            </li>
            <li><a href="home.php" class="navlink">Visit Website</a></li>
        </ul>
    </nav>
</div>

<div class="menu2" >        
    <form action="includes/user-logout.inc.php" method="POST">
        <h6><?php echo $_SESSION['admin_username']?></h6>
        <button type="submit" name="logoutbtn" class="btn btn-danger">Logout</button>
    </form>
</div>

<script>
    window.onclick = function(event) 
    {
        if (!event.target.matches('.dropbtn')) 
        {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) 
            {
                var openDropdown = dropdowns[i];
                if (openDropdown.style.display === "block") 
                {
                    openDropdown.style.display = "none";
                }
            }
        }
    }
</script>

<script type="text/javascript">
    document.querySelectorAll(".navlink").forEach((link) => {
        if (link.href === window.location.href) 
        {
            link.classList.add("active");
            link.setAttribute("aria-current", "page");
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>