<?php
session_start();
$id=$_SESSION['product_id'];
$buy_quantity=$_POST['buy_quantity'];
$_SESSION['buy_quantity']=$buy_quantity;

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
        <h1 class="text-success text-center">Payment</h1>
        <form action="../actions/payment.php" method="post">
            <label for="product-name" class="form-label">Product Name</label>
            <h2 class="fw-bold" id="product-name"><?= $items['product_name'] ?></h2>

            <div class="row">
                <div class="col-6">
                    <label for="total-price" class="form-label">Total Price</label>
                    <h2 class="fw-bold" id="total-price">$ <?= $items['price']*$buy_quantity ?></h2>
                </div>
                <div class="col-6">
                    <label for="buy-quantity" class="form-label">Buy Quantity <span class="text-danger">*</span></label>
                    <h2 class="fw-bold" id="buy-quantity"><?= $buy_quantity ?></h2>
                    <p class="text-danger">Maximum of <?= $items['quantity'] ?></p>
                </div>
            </div>
            <label for="buy-quantity" class="form-label">Payment</label>
            <input type="number" name="payment" id="payment" class="form-control" min="<?= $items['price']*$buy_quantity ?>" step="0.01" required>

            <button type="submit" class="btn btn-success mt-4 w-100">Pay</button>
        </form>
    </div>

    <!-- Bootstrap 5.3.8 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>