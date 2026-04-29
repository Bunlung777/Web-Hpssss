<?php
require_once "../Service/ProductService.php";

$service = new ProductService();

if(isset($_POST['ids'])){
    $service->deleteMultiple($_POST['ids']);
}

if(isset($_POST['id'])){
    $service->delete($_POST['id']);
}

header("Location:index.php");
exit();
?>