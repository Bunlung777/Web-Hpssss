<?php
session_start();
require_once "../Service/ProductService.php";

$service = new ProductService();
if($_SERVER['REQUEST_METHOD']=="POST"){
$service->update(
    $_POST['id'],
    $_POST['name'],
    $_POST['price'],
    $items = $_POST['item']
);
}
header("Location:index.php");
?>