<?php
    session_start();
    $id=$_SESSION['product_id'];

    include "../classes/Product.php";

    $product=new Product;

    $product->editProduct($_POST, $id);
?>