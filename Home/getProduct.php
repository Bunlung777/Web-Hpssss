<?php

require_once "../Service/ProductService.php";

$service = new ProductService();

$product = $service->getById($_GET['id']);

$product['item'] = json_decode($product['item'], true);
echo json_encode($product);


?>