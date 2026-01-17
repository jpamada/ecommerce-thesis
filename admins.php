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
    <?php require 'includes/dbhandler.inc.php'; ?>
    <?php require 'assets/navbar-db.php'; ?>

    <div class="container py-5">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex justify-content-between py-4">
                        <h2>Admin Database</h2>
                        <button type="button" class="btn btn-success float-start" data-bs-toggle="modal" data-bs-target="#AddUserModal">
                            Add New Admin
                        </button>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_GET['error'])) {
                        ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> <?php echo $_GET['error']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php
                        } else if (isset($_GET['success'])) {
                        ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> <?php echo $_GET['success']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php
                        }
                        ?>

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
                                <?php
                                    $query = "SELECT * FROM admins WHERE isDeleted = 0";
                                    $result = mysqli_query($conn, $query);
                                    if (!$result) 
                                    {
                                        header("Location: users.php?error=SQL Error");
                                        exit();
                                    } 
                                    else 
                                    {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                        <tr>
                                            <td class="admin_id"> <?php echo $row['admin_id'] ?> </td>
                                            <td> <?php echo $row['admin_fname'] ?> </td>
                                            <td> <?php echo $row['admin_lname'] ?> </td>
                                            <td> <?php echo $row['admin_username'] ?> </td>
                                            <td> <?php echo $row['admin_email'] ?> </td>
                                            <td> <?php echo $row['admin_contact'] ?> </td>
                                            <td>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#<?php echo $row['admin_id']; ?>">View More</button>

                                                <div class="modal fade" id="<?php echo $row['admin_id']; ?>" tabindex="-1" aria-labelledby="UserIDModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body view-users-modal">

                                                                <div class="user-content">
                                                                    <center class="user-img">
                                                                        <img src="img/admins-img/<?php echo $row['admin_image']; ?>" alt="User Image">
                                                                    </center>
                                                                    <div class="user-info ">

                                                                        <div class="info info-padding">
                                                                            <h6 class="label">Full Name</h6>
                                                                            <h6 class="user name"><?php echo $row['admin_fname'] . " " . $row['admin_lname']; ?> </h6>
                                                                        </div>

                                                                        <div class="info info-padding">
                                                                            <h6 class="label">Username</h6>
                                                                            <h6 class="user name"><?php echo $row['admin_username'] ?> </h6>
                                                                        </div>

                                                                        <div class="info info-padding">
                                                                            <h6 class="label">Email</h6>
                                                                            <h6 class="user"><?php echo $row['admin_email'] ?> </h6>
                                                                        </div>

                                                                        <div class="info info-padding">
                                                                            <h6 class="label">ID Number</h6>
                                                                            <h6 class="user"><?php echo $row['admin_id'] ?> </h6>
                                                                        </div>

                                                                        <div class="info info-padding">
                                                                            <h6 class="label">Contact</h6>
                                                                            <h6 class="user"><?php echo $row['admin_contact'] ?> </h6>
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
                                                <button type="button" class="btn btn-warning update_admin_btn" data-bs-toggle="modal" data-bs-target="#updateModal" value="<?php echo $row['admin_id'] ?>">Update</button>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger delete_admin_btn" data-bs-toggle="modal" data-bs-target="#deleteModal" value="<?php echo $row['admin_id'] ?>">Delete</button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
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
                    <h1 class="modal-title fs-5" id="AddUserModalLabel">Add New Admin</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <hr>
                <form class="addForm" action="includes/admin-add.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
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
                            <input type="text" class="form-control" id="contact" name="contact">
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
                            <h6 class="label mb-3">Profile Image</h6>
                            <input class="form-control" type="file" name="image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary modal-btn close-btn" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="AddAdminBTN" class="btn btn-primary modal-btn">Add Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="UpdateAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="UpdateAdminModalLabel">Update Admin</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/admin-update.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="modal-body">

                        <input type="hidden" name="admin_id" id="admin_id">

                        <div class="form-group mb-4">
                            <div class="form-box">
                                <h6 class="label mb-3">First Name</h6>
                                <input type="text" class="form-control" name="admin_fname" id="admin_fname" placeholder="First Name">
                            </div>

                            <div class="form-box">
                                <h6 class="label mb-3">Last Name</h6>
                                <input type="text" class="form-control" name="admin_lname" id="admin_lname" placeholder="Last Name">
                            </div>
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Username</h6>
                            <input type="text" class="form-control" name="admin_username" id="admin_username" placeholder="Username">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Email</h6>
                            <input type="email" class="form-control" name="admin_email" id="admin_email" placeholder="Email">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Contact Number</h6>
                            <input type="text" class="form-control" name="admin_contact" id="admin_contact" placeholder="Mobile Number">
                        </div>

                        <div class="form-box mb-4">
                            <h6 class="label mb-3">Profile Image</h6>
                            <input class="form-control" type="file" name="image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary modal-btn close-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="updateAdmin" class="btn btn-success modal-btn">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="DeleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="DeleteUserModalLabel">Delete Admin</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/admin-delete.inc.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="delete_admin_id" name="delete_admin_id">
                        <h4>
                            Are you sure, you want to delete this admin?
                        </h4>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="deleteAdmin" class="btn btn-danger">Confirm Delete</button>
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
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="js/admin-update.js"></script>
    <script src="js/admin-delete.js"></script>
</body>

</html>