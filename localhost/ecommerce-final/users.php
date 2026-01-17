<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users Database</title>

    <!-- Navbar DB CSS -->
    <link rel="stylesheet" href="css/navbar-db.css">
    <!-- Modal CSS -->
    <link rel="stylesheet" href="css/modal.css">

    <!-- Bootsrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Datatable CDN -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css" />
    <!-- JQuery CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
<!-- Bootsrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<!-- JQuery CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>
#container {
	margin: 0 auto;
}
nav {
	margin: 50px 0;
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
    background-color: oran;
}

nav a {
	display:block;
	padding:0 10px;
	color: white;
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
</style>

<div id="container">
    <nav>
        <ul>
            display: flex;
            right: auto;
            align-items: center; /* Aligns the form items vertically */
            gap: 10px; /* Adds space between the username and the logout button */
            right: auto;
            margin-left: 1500px;
            margin-top: -55px;
            <ul>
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
        <h6>gab</h6>
        <button type="submit" name="logoutbtn" class="btn btn-danger">Logout</button>
    </form>
</div>
</nav>

<script>
    window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.style.display === "block") {
                openDropdown.style.display = "none";
            }
        }
    }
}
</script>

<script type="text/javascript">
    document.querySelectorAll(".navlink").forEach((link) => {
        if (link.href === window.location.href) {
            link.classList.add("active");
            link.setAttribute("aria-current", "page");
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex justify-content-between py-4">
                        <h2>User Database</h2>
                        <button type="button" class="btn btn-success float-start" data-bs-toggle="modal" data-bs-target="#AddUserModal">
                            Add New User
                        </button>
                    </div>
                    <div class="card-body">
                        <table id="DataTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>View More</th>
                                    <th>Update</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="user_id"> 1 </td>
                                    <td> johnrey </td>
                                    <td> pamada </td>
                                    <td> johnrey123 </td>
                                    <td> johnrey@gmail.com </td>
                                    <td> 2147483647 </td>
                                    <td>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#1">View More</button>

                                        <div class="modal fade" id="1" tabindex="-1" aria-labelledby="UserIDModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body view-users-modal">

                                                        <div class="user-content">
                                                            <center class="user-img">
                                                                <img src="img/users-img/johnrey123.jpg" alt="User Image">
                                                            </center>
                                                            <div class="user-info ">

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Full Name</h6>
                                                                    <h6 class="user name">johnrey pamada </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Username</h6>
                                                                    <h6 class="user name">johnrey123 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Email</h6>
                                                                    <h6 class="user">johnrey@gmail.com </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">ID Number</h6>
                                                                    <h6 class="user">1 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Contact</h6>
                                                                    <h6 class="user">2147483647 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Inquiry Count</h6>
                                                                    <h6 class="user">13 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Address</h6>
                                                                    <h6 class="user name">123 </h6>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary modal-btn close-btn" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-warning update_user_btn" data-bs-toggle="modal" data-bs-target="#updateModal" value="1">Update</button>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger delete_user_btn" data-bs-toggle="modal" data-bs-target="#deleteModal" value="1">Delete</button>
                                    </td>
                                </tr>
                                                                <tr>
                                    <td class="user_id"> 2 </td>
                                    <td> gab </td>
                                    <td> retuya </td>
                                    <td> gabby </td>
                                    <td> gabby@gmail.com </td>
                                    <td> 09604826134 </td>
                                    
                                    <td>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#2">View More</button>
                                        <div class="modal fade" id="2" tabindex="-1" aria-labelledby="UserIDModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body view-users-modal">

                                                        <div class="user-content">
                                                            <center class="user-img">
                                                                <img src="img/users-img/gabby.jpg" alt="User Image">
                                                            </center>
                                                            <div class="user-info ">

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Full Name</h6>
                                                                    <h6 class="user name">gab retuya </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Username</h6>
                                                                    <h6 class="user name">gabby </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Email</h6>
                                                                    <h6 class="user">gabby@gmail.com </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">ID Number</h6>
                                                                    <h6 class="user">2 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Contact</h6>
                                                                    <h6 class="user">09604826134 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Inquiry Count</h6>
                                                                    <h6 class="user">0 </h6>
                                                                </div>

                                                                <div class="info info-padding">
                                                                    <h6 class="label">Address</h6>
                                                                    <h6 class="user name">tondo </h6>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary modal-btn close-btn" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-warning update_user_btn" data-bs-toggle="modal" data-bs-target="#updateModal" value="2">Update</button>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger delete_user_btn" data-bs-toggle="modal" data-bs-target="#deleteModal" value="2">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="AddUserModal" tabindex="-1" aria-labelledby="AddUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="AddUserModalLabel">Add New User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <hr>
                <form class="addForm" action="includes/user-add.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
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
                        <button type="submit" name="AddUserBTN" class="btn btn-primary modal-btn">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="UpdateUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="UpdateUserModalLabel">Update User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/user-update.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="modal-body">

                        <input type="hidden" name="user_id" id="user_id">

                        <div class="form-group mb-4">
                            <div class="form-box">
                                <h6 class="label mb-3">First Name</h6>
                                <input type="text" class="form-control" name="user_fname" id="user_fname" placeholder="First Name">
                            </div>

                            <div class="form-box">
                                <h6 class="label mb-3">Last Name</h6>
                                <input type="text" class="form-control" name="user_lname" id="user_lname" placeholder="Last Name">
                            </div>
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Username</h6>
                            <input type="text" class="form-control" name="username" id="username" placeholder="Username">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Email</h6>
                            <input type="email" class="form-control" name="user_email" id="user_email" placeholder="Email">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3   ">Contact Number</h6>
                            <input type="text" class="form-control" name="user_contact" id="user_contact" placeholder="Mobile Number">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Address <span class="address-label">(House No, Street Name, Barangay, City)</span> </h6>
                            <input type="text" class="form-control" name="user_address" id="user_address" placeholder="Address">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Profile Image</h6>
                            <input class="form-control" type="file" name="image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary modal-btn close-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="updateUser" class="btn btn-success modal-btn">Update</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="DeleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="DeleteUserModalLabel">Delete User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/user-delete.inc.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="delete_user_id" name="delete_user_id">
                        <h4>
                            Are you sure, you want to delete this user?
                        </h4>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="deleteUser" class="btn btn-danger">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#DataTable').DataTable();
        });
    </script>
    
    <script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script src="js/user-update.js"></script>
    <script src="js/user-delete.js"></script>
</body>

</html>