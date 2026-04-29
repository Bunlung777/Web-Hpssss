<?php
session_start();

require_once "../Service/AuthService.php";

$service = new AuthService();

$user = $service->login(
    $_POST['username'],
    $_POST['password']
);

if($user){
    
    $_SESSION['success'] = "Login success";
    $_SESSION['user'] = $user['id'];
    header("Location: /Home/index.php");
    exit;

}else{

    $_SESSION['error'] = "Wrong email or password";

    header("Location: login.php");
    exit;

}