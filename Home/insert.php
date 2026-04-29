<?php

require_once "../Service/ProductService.php";

$service = new ProductService();

if($_SERVER['REQUEST_METHOD']=="POST"){

$name = $_POST['name'];
$price = $_POST['price'];
$img = $_FILES['img']['tmp_name'];
$items = $_POST['item']; 
$service->create($name,$price,$img,$items);

    header("Location:index.php");
}

?>