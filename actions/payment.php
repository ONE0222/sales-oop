<?php
session_start();
$id=$_SESSION['product_id'];
$buy_quantity=$_SESSION['buy_quantity'];

include "../classes/Product.php";
$product=new Product;

$result=$product->getProduct($id);
$items=$result->fetch_assoc();

$new_quantity=$items['quantity']-$buy_quantity;
$product->buyProduct($new_quantity, $id);
?>