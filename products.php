<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Products Database</title>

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
    <?php require 'assets/navbar-db.php'; ?>
    <?php require 'includes/dbhandler.inc.php' ?>

    <div class="container py-5">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex justify-content-between py-4">
                        <h2>Product Database</h2>
                        <button type="button" class="btn btn-success float-start" data-bs-toggle="modal" data-bs-target="#AddProductModal">
                            Add New Product
                        </button>
                    </div>
                    <div class="card-body">

                        <?php
                        if (isset($_GET['error'])) 
                        {
                        ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> <?php echo $_GET['error']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php
                        } 
                        else if (isset($_GET['success'])) 
                        {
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
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>View</th>
                                    <th>Update</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] === 1 && isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === 1) 
                                {
                                    $query = "SELECT * FROM products WHERE isDeleted = 0";
                                    $result = mysqli_query($conn, $query);
                                    if (!$result) 
                                    {
                                        header("Location: products.php?error=SQL Error");
                                        exit();
                                    } 
                                    else 
                                    {
                                        while ($row = mysqli_fetch_assoc($result)) 
                                        {
                                    ?>
                                            <tr>
                                                <td class="product_id"> <?php echo $row['product_id'] ?> </td>
                                                <td> <?php echo $row['product_name'] ?> </td>
                                                <td> <?php echo $row['product_category'] ?> </td>
                                                <td>₱<?php echo $row['product_price'] ?> </td>
                                                <td> <?php echo $row['product_quantity'] ?> </td>
                                                <td>
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#<?php echo $row['product_id']; ?>">View More</button>

                                                    <div class="modal fade" id="<?php echo $row['product_id']; ?>" tabindex="-1" aria-labelledby="ProductIDModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h1 class="modal-title fs-5" id="ProductIDModalLabel">#<?php echo $row['product_id'] . " " . $row['product_name']; ?> </h1>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">

                                                                    <div class="user-content">
                                                                        <center class="user-img">
                                                                            <img src="img/products-img/<?php echo $row['product_image']; ?>" alt="Product Image">
                                                                        </center>
                                                                        <div class="user-info ">

                                                                            <div class="info info-padding">
                                                                                <h6 class="label">Product Name</h6>
                                                                                <h6 class="user name"><?php echo $row['product_name'] ?> </h6>
                                                                            </div>

                                                                            <div class="info info-padding">
                                                                                <h6 class="label">Product ID</h6>
                                                                                <h6 class="user"><?php echo $row['product_id'] ?> </h6>
                                                                            </div>

                                                                            <div class="info info-padding">
                                                                                <h6 class="label">Category</h6>
                                                                                <h6 class="user name"><?php echo $row['product_category'] ?> </h6>
                                                                            </div>

                                                                            <div class="info info-padding">
                                                                                <h6 class="label">Price</h6>
                                                                                <h6 class="user">₱<?php echo $row['product_price'] ?> </h6>
                                                                            </div>

                                                                            <div class="info info-padding">
                                                                                <h6 class="label">Quantity</h6>
                                                                                <h6 class="user"><?php echo $row['product_quantity'] ?> </h6>
                                                                            </div>

                                                                            <div class="info info-padding">
                                                                                <h6 class="label">Description</h6>
                                                                                <h6 style="text-align: justify; font-weight:600; font-size:medium; letter-spacing:.2px;"><?php echo $row['product_desc'] ?> </h6>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-warning update_product_btn" data-bs-toggle="modal" data-bs-target="#updateModal" value="<?php echo $row['product_id'] ?>">Update</button>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger delete_product_btn" data-bs-toggle="modal" data-bs-target="#deleteModal" value="<?php echo $row['product_id'] ?>">Delete</button>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                }
                                else
                                {
                                    echo "<script>alert('Access restricted. Please log in as an admin to view this page.'); window.location.href='login.php';</script>";
                                    exit();
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="AddProductModal" tabindex="-1" aria-labelledby="AddProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="AddProductModalLabel">Add New Product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/product-add.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="modal-body">

                        <div class="form-box mb-4">
                            <label class="label mb-3">Product Name</label>
                            <input type="text" class="form-control" name="name">
                        </div>

                        <div class="form-group category d-flex flex-column mb-3">
                            <label class="label mb-1">Category</label>
                            <div class="form-control d-flex flex-wrap gap-2 border-0 py-3">

                                <input type="radio" class="btn-check" name="category" value="Shirt" id="option1" autocomplete="off" checked>
                                <label class="btn btn-outline-secondary" for="option1">Shirt</label>

                                <input type="radio" class="btn-check" name="category" value="Hoodie" id="option2" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="option2">Hoodie</label>

                                <input type="radio" class="btn-check" name="category" value="Sweatshirt" id="option3" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="option3">Sweatshirt</label>

                                <input type="radio" class="btn-check" name="category" value="Pants" id="option4" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="option4">Pants</label>

                                <input type="radio" class="btn-check" name="category" value="Headgear" id="option5" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="option5">Headgear</label>

                                <input type="radio" class="btn-check" name="category" value="Socks" id="option6" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="option6">Socks</label>
  
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-box">
                                <label class="label mb-3">Price</label>
                                <input type="text" class="form-control" name="price">
                            </div>

                            <div class="form-box">
                                <label class="label mb-3">Quantity</label>
                                <input type="text" class="form-control" name="quantity">
                            </div>
                        </div>

                        <div class="form-box mb-3">
                            <label class="label mb-3">Description</label>
                            <textarea class="form-control" name="description"></textarea>
                        </div>

                        <div class="form-box mb-4">
                            <label class="label mb-3">Product Image</label>
                            <input class="form-control" type="file" name="image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="AddProductBTN" class="btn btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="UpdateProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="UpdateProductModalLabel">Update Product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/product-update.inc.php" method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="modal-body">

                        <input type="hidden" id="product_id" name="product_id">

                        <div class="form-box mb-4">
                            <label class="label mb-3">Product Name</label>
                            <input type="text" class="form-control" id="product_name" name="product_name">
                        </div>

                        <div class="form-group category d-flex flex-column mb-3">
                            <label class="label mb-1">Category</label>
                            <div class="form-control d-flex flex-wrap gap-2 border-0 py-3">

                                <input type="radio" class="btn-check" name="product_category" value="Shirt" id="opt6" autocomplete="off" checked>
                                <label class="btn btn-outline-secondary" for="opt6">Shirt</label>

                                <input type="radio" class="btn-check" name="product_category" value="Hoodie" id="opt7" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="opt7">Hoodie</label>

                                <input type="radio" class="btn-check" name="product_category" value="Sweatshirt" id="opt8" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="opt8">Sweatshirt</label>

                                <input type="radio" class="btn-check" name="product_category" value="Pants" id="opt9" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="opt9">Pants</label>

                                <input type="radio" class="btn-check" name="product_category" value="Headgear" id="opt10" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="opt10">Headgear</label>

                                <input type="radio" class="btn-check" name="product_category" value="Socks" id="opt11" autocomplete="off">
                                <label class="btn btn-outline-secondary" for="opt11">Socks</label>
  
                            </div>
                        </div>


                        <div class="form-group mb-3">
                            <div class="form-box">
                                <label class="label mb-3">Price</label>
                                <input type="text" class="form-control" id="product_price" name="product_price">
                            </div>

                            <div class="form-box">
                                <label class="label mb-3">Quantity</label>
                                <input type="number" class="form-control" id="product_quantity" name="product_quantity">
                            </div>
                        </div>

                        <div class="form-box mb-3">
                            <label class="label mb-3">Description</label>
                            <textarea class="form-control" id="product_desc" name="product_desc"></textarea>
                        </div>

                        <div class="form-box mb-4">
                            <label class="label mb-3">Product Image</label>
                            <input class="form-control" type="file" name="image" id="image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="updateProduct" class="btn btn-success">Confirm Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="DeleteProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="DeleteProductModalLabel">Delete Product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="includes/product-delete.inc.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="delete_product_id" name="delete_product_id">
                        <h4>
                            Are you sure, you want to delete this product?
                        </h4>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="deleteProduct" class="btn btn-danger">Confirm Delete</button>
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

    <script src="js/product-update.js"></script>
    <script src="js/product-delete.js"></script>
</body>

</html>