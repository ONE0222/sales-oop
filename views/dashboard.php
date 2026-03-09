<?php
session_start();

include "../classes/Product.php";
$product = new Product;
$result = $product->getAllProduct();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Dashboard</title>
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

    <div class="container w-75 mt-2">
        <div class="row">
            <div class="col-6">
                <h1 class="fw-bold">Product List</h1>
            </div>
            <div class="col-6">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-info float-end" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    Add Product
                </button>
            </div>
        </div>
        <?php
        if ($result->num_rows == 0) {
        ?>
            <div class="container bg-dark mt-2">
                <h2 class="text-danger ">No products</p>
            </div>
        <?php } else{?>
            <div class="container w-100 mt-2">
                <table class="table">
                    <thead class="table-dark text-white">
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while($prod=$result->fetch_assoc()){
                        ?>
                        <tr>
                            <td><?= $prod['id'] ?></td>
                            <td><?= $prod['product_name'] ?></td>
                            <td><?= $prod['price'] ?></td>
                            <td><?= $prod['quantity'] ?></td>
                            <td><a href="edit-product.php?id=<?= $prod['id'] ?>" class="btn btn-warning">Edit</a> <a href="../actions/delete-product.php?id=<?= $prod['id'] ?>" class="btn btn-danger">Delete</a></td>
                            <td>
                            <?php
                            if($prod['quantity']!=0){
                            ?>
                            <a href="buy-product.php?id=<?= $prod['id'] ?>" class="btn btn-success">Buy</a>
                            <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 text-info" id="addProductModalLabel">Add Product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="../actions/add-product.php" method="post">
                        <label for="product-name" class="form-label">Product Name</label>
                        <input type="text" name="product_name" id="product-name" class="form-control" required>

                        <div class="row">
                            <div class="col-6">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" name="price" id="price" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-6">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" min="0" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-info mt-4 w-100">Add</button>
                    </form>
                </div>
                <!-- <div class="modal-footer">
                        
                    </div> -->
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3.8 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        const myModal = document.getElementById('myModal')
        const myInput = document.getElementById('myInput')

        myModal.addEventListener('shown.bs.modal', () => {
            myInput.focus()
        })
    </script>
</body>

</html>