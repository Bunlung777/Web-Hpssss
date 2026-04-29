<?php

require_once "../Service/AuthService.php";

$service = new AuthService();
if($_SERVER['REQUEST_METHOD']=="POST"){
$username = $_POST['username'];
$password = $_POST['password'];

$result = $service->register($username,$password);
if($result){
    $_SESSION['success'] = "Register success";

}else{
    $_SESSION['error'] = "Username already exists";
}
header("Location:register.php");
}
?>