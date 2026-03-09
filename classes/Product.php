<?php
require_once "Database.php";

class Product extends Database{
    // private $product_name;
    // private $price;
    // private $quantity;

    public function getAllProduct(){
        $sql="SELECT * FROM products";

        if($result=$this->conn->query($sql)){
            return $result;
        } else{
            die("Error get all product: ".$this->conn->error);
        }
    }

    public function addProduct($request){
        $product_name=$request['product_name'];
        $price=$request['price'];
        $quantity=$request['quantity'];

        $sql="INSERT INTO products(`product_name`, `price`, `quantity`) VALUES ('$product_name', '$price', '$quantity')";

        if($this->conn->query($sql)){
            header("location: ../views/dashboard.php");
        } else{
            die("Error add product: ".$this->conn->error);
        }
    }

    public function getProduct($id){
        $sql="SELECT * FROM products WHERE id=$id";

        if($result=$this->conn->query($sql)){
            return $result;
        } else{
            die("Error get product: ".$this->conn->error);
        }
    }

    public function editProduct($request, $id){
        $product_name=$request['product_name'];
        $price=$request['price'];
        $quantity=$request['quantity'];

        $sql="UPDATE products SET product_name='$product_name', price=$price, quantity=$quantity WHERE id=$id";

        if($this->conn->query($sql)){
            header("location: ../views/dashboard.php");
            exit;
        } else{
            die("Error edit product: ".$this->conn->error);
        }
    }

    public function buyProduct($new_quantity, $id){
        $sql="UPDATE products SET quantity=$new_quantity WHERE id=$id";

        if($this->conn->query($sql)){
            header("location: ../views/dashboard.php");
            exit;
        } else{
            die("Error edit product: ".$this->conn->error);
        }
    }

    public function deleteProduct($id){
        $sql="DELETE FROM products WHERE id=$id";

        if($this->conn->query($sql)){
            header("location: ../views/dashboard.php");
        } else{
            die("Error delete product: ".$this->conn->error);
        }
    }
}
?>