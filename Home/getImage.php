<?php

require_once "../Service/ProductService.php";

$service = new ProductService();

$id = $_GET['id'];

$product = $service->getImage($id);

header("Content-Type: image/jpeg");
echo $product['img'];

?>