<?php
$id=$_GET['id'];
session_start();
$_SESSION['product_id']=$id;

include "../classes/Product.php";
$product=new Product;
$result=$product->getProduct($id);
$items=$result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Edit Product</title>
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="h2">Home</a>
            <div class="navbar-nav">
                <div class="row">
                    <div class="col-6">
                        Welcome, <?= $_SESSION['username'] ?>
                    </div>
                    <div class="col-6">
                        <form action="../actions/logout.php" method="post">
                            <button type="submit" class="btn btn-danger">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container w-50">
        <h1 class="text-warning text-center">Edit Product</h1>
        <form action="../actions/edit-product.php" method="post">
            <label for="product-name" class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product-name" class="form-control" value="<?= $items['product_name'] ?>" required>

            <div class="row">
                <div class="col-6">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" name="price" id="price" class="form-control" value="<?= $items['price'] ?>" step="0.01" required>
                </div>
                <div class="col-6">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" min="0" value="<?= $items['quantity'] ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-warning mt-4 w-100">Edit</button>
        </form>
    </div>

    <!-- Bootstrap 5.3.8 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>